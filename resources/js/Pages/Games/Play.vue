<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import axios from 'axios'
import App from '../../Layouts/App.vue'

const props = defineProps({
  attempt: {
    type: Object,
    required: true,
  },
  questions: {
    type: Array,
    required: true,
  },
  crossword: {
    type: Object,
    default: null,
  },
})

const form = useForm({ answers: {} })
const secondsLeft = ref(props.attempt.remaining_seconds)
const activeQuestion = ref(0)
const quizFeedback = ref(null)
const quizError = ref('')
const quizResults = ref({})
const checkingAnswer = ref(false)
const matchedPositions = ref([])
const flippedCards = ref([])
const submitted = ref(false)
const crosswordLetters = ref({})
const crosswordChecks = ref({})
const activeCrosswordEntry = ref(null)
let clockInterval
let flipTimeout
let quizNextTimeout

const timerText = computed(() => {
  const minutes = Math.floor(secondsLeft.value / 60).toString().padStart(2, '0')
  const seconds = (secondsLeft.value % 60).toString().padStart(2, '0')

  return `${minutes}:${seconds}`
})

const modeName = computed(() => ({
  kuis: 'Kuis Cepat',
  tts: 'Teka-Teki Silang',
  memory: 'Memory Card',
}[props.attempt.mode]))

const currentQuizQuestion = computed(() => props.questions[activeQuestion.value] ?? null)
const livePoints = computed(() => {
  const results = props.attempt.mode === 'kuis'
    ? Object.values(quizResults.value)
    : props.attempt.mode === 'tts'
      ? Object.values(crosswordChecks.value)
        .filter((check) => typeof check.isCorrect === 'boolean')
        .map((check) => check.isCorrect)
      : Array(matchedPositions.value.length).fill(true)

  return results.filter((isCorrect) => isCorrect).length * 10
    - results.filter((isCorrect) => !isCorrect).length * 2
})
const memoryCards = ref([])

const acrossClues = computed(() => props.crossword?.entries.filter((entry) => entry.direction === 'across') ?? [])
const downClues = computed(() => props.crossword?.entries.filter((entry) => entry.direction === 'down') ?? [])

if (props.attempt.mode === 'tts' && props.crossword) {
  for (const cell of props.crossword.cells) {
    crosswordLetters.value[cell.key] = ''
  }

  activeCrosswordEntry.value = acrossClues.value[0] ?? downClues.value[0] ?? null
}

if (props.attempt.mode === 'memory') {
  memoryCards.value = props.questions.flatMap((question) => [
    { id: `${question.position}-first`, position: question.position, side: 'first', text: question.prompt },
    { id: `${question.position}-match`, position: question.position, side: 'match', text: question.answer },
  ])

  for (let index = memoryCards.value.length - 1; index > 0; index--) {
    const swapIndex = Math.floor(Math.random() * (index + 1))
    ;[memoryCards.value[index], memoryCards.value[swapIndex]] = [memoryCards.value[swapIndex], memoryCards.value[index]]
  }
}

function isCardVisible(card) {
  return matchedPositions.value.includes(card.position)
    || flippedCards.value.some((flippedCard) => flippedCard.id === card.id)
}

function revealCard(card) {
  if (submitted.value || isCardVisible(card) || flippedCards.value.length === 2) {
    return
  }

  flippedCards.value.push(card)

  if (flippedCards.value.length !== 2) {
    return
  }

  const [firstCard, secondCard] = flippedCards.value
  const isMatch = firstCard.position === secondCard.position && firstCard.side !== secondCard.side

  if (isMatch) {
    matchedPositions.value.push(firstCard.position)
    form.answers[firstCard.position] = props.questions.find(
      (question) => question.position === firstCard.position,
    ).answer
    flippedCards.value = []
    return
  }

  flipTimeout = window.setTimeout(() => {
    flippedCards.value = []
  }, 800)
}

function advanceQuizQuestion() {
  if (activeQuestion.value === props.questions.length - 1) {
    submitAnswers()
    return
  }

  activeQuestion.value++
  quizFeedback.value = null
  checkingAnswer.value = false
}

function chooseQuizAnswer(answer) {
  if (submitted.value || checkingAnswer.value || quizFeedback.value || !currentQuizQuestion.value) {
    return
  }

  const question = currentQuizQuestion.value
  form.answers[question.position] = answer
  checkingAnswer.value = true
  quizError.value = ''

  axios.post(`/games/attempts/${props.attempt.id}/answer`, {
    position: question.position,
    answer,
  })
    .then(({ data }) => {
      if (submitted.value) {
        return
      }

      checkingAnswer.value = false
      quizResults.value[question.position] = data.is_correct
      quizFeedback.value = {
        isCorrect: data.is_correct,
        correctAnswer: data.correct_answer,
        selectedAnswer: answer,
      }
      quizNextTimeout = window.setTimeout(advanceQuizQuestion, 1200)
    })
    .catch((error) => {
      if (submitted.value) {
        return
      }

      checkingAnswer.value = false
      quizError.value = error.response?.data?.message ?? 'Jawaban belum dapat diperiksa. Silakan pilih lagi untuk mencoba.'
    })
}

function skipQuizQuestion() {
  if (submitted.value || checkingAnswer.value || quizFeedback.value || !currentQuizQuestion.value) {
    return
  }

  quizError.value = ''
  form.answers[currentQuizQuestion.value.position] = ''
  quizFeedback.value = { isSkipped: true }
  quizNextTimeout = window.setTimeout(advanceQuizQuestion, 1200)
}

function focusCrosswordCell(key) {
  document.getElementById(`crossword-cell-${key.replace(':', '-')}`)?.focus()
}

function selectCrosswordEntry(entry, shouldFocus = true) {
  activeCrosswordEntry.value = entry

  if (!shouldFocus) {
    return
  }

  const firstEmptyCell = entry.cells.find((key) => crosswordLetters.value[key] === '')

  focusCrosswordCell(firstEmptyCell ?? entry.cells[0])
}

function selectEntryForCell(cell) {
  if (activeCrosswordEntry.value?.cells.includes(cell.key)) {
    return
  }

  const entryPosition = cell.across_position ?? cell.down_position
  const entry = props.crossword.entries.find((candidate) => candidate.position === entryPosition)

  if (entry) {
    activeCrosswordEntry.value = entry
  }
}

function selectCrosswordCell(cell) {
  const entries = props.crossword.entries.filter((entry) => (
    entry.position === cell.across_position || entry.position === cell.down_position
  ))

  if (entries.length === 0) {
    return
  }

  if (entries.length === 1) {
    activeCrosswordEntry.value = entries[0]
    return
  }

  const activeIndex = entries.findIndex((entry) => (
    entry.position === activeCrosswordEntry.value?.position
    && entry.direction === activeCrosswordEntry.value?.direction
  ))

  activeCrosswordEntry.value = entries[(activeIndex + 1) % entries.length]
}

function crosswordCellLabel(cell) {
  const clues = []

  if (cell.across_position !== null) {
    clues.push(`mendatar ${cell.across_position}`)
  }

  if (cell.down_position !== null) {
    clues.push(`menurun ${cell.down_position}`)
  }

  return `Kotak${cell.number ? ` nomor ${cell.number}` : ''}${clues.length ? `, ${clues.join(' dan ')}` : ''}`
}

function updateCrosswordLetter(event, cell) {
  const letter = Array.from(event.target.value)
    .filter((character) => /[\p{L}\p{N}]/u.test(character))
    .slice(-1)[0]?.toUpperCase() ?? ''

  event.target.value = letter
  crosswordLetters.value[cell.key] = letter

  for (const entry of props.crossword.entries) {
    const answer = entry.cells.map((key) => crosswordLetters.value[key]).join('')
    form.answers[entry.position] = answer

    if (entry.cells.every((key) => crosswordLetters.value[key] !== '')) {
      checkCrosswordEntry(entry, answer)
    } else {
      delete crosswordChecks.value[entry.position]
    }
  }

  selectEntryForCell(cell)
  const activeEntry = activeCrosswordEntry.value
  const activeCellIndex = activeEntry?.cells.indexOf(cell.key) ?? -1

  const nextCell = activeEntry?.cells[activeCellIndex + 1]

  if (nextCell) {
    focusCrosswordCell(nextCell)
  }
}

function checkCrosswordEntry(entry, answer) {
  const previousCheck = crosswordChecks.value[entry.position]

  if (
    previousCheck?.answer === answer
    && (previousCheck.checking || typeof previousCheck.isCorrect === 'boolean')
  ) {
    return
  }

  crosswordChecks.value[entry.position] = { answer, checking: true }

  axios.post(`/games/attempts/${props.attempt.id}/answer`, {
    position: entry.position,
    answer,
  })
    .then(({ data }) => {
      if (submitted.value || form.answers[entry.position] !== answer) {
        return
      }

      crosswordChecks.value[entry.position] = {
        answer,
        isCorrect: data.is_correct,
        correctAnswer: data.correct_answer,
      }
    })
    .catch((error) => {
      if (submitted.value || form.answers[entry.position] !== answer) {
        return
      }

      crosswordChecks.value[entry.position] = {
        answer,
        error: error.response?.data?.message ?? 'Jawaban belum dapat diperiksa.',
      }
    })
}

function moveToPreviousCrosswordLetter(event, cell) {
  if (event.target.value !== '' || !activeCrosswordEntry.value) {
    return
  }

  const cellIndex = activeCrosswordEntry.value.cells.indexOf(cell.key)

  if (cellIndex > 0) {
    event.preventDefault()
    focusCrosswordCell(activeCrosswordEntry.value.cells[cellIndex - 1])
  }
}

function submitAnswers() {
  if (submitted.value) {
    return
  }

  submitted.value = true
  form.post(`/games/attempts/${props.attempt.id}/finish`, {
    preserveScroll: true,
    onError: () => {
      submitted.value = false
    },
  })
}

onMounted(() => {
  if (secondsLeft.value <= 0) {
    submitAnswers()
    return
  }

  clockInterval = window.setInterval(() => {
    if (secondsLeft.value > 0) {
      secondsLeft.value--
    }

    if (secondsLeft.value <= 0) {
      window.clearInterval(clockInterval)
      submitAnswers()
    }
  }, 1000)
})

onUnmounted(() => {
  window.clearInterval(clockInterval)
  window.clearTimeout(flipTimeout)
  window.clearTimeout(quizNextTimeout)
})
</script>

<template>
  <Head :title="`${modeName} Level ${attempt.level} | Clinicore`" />

  <App>
    <main class="mx-auto max-w-4xl px-5 py-8 sm:px-6 sm:py-12">
      <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
          <Link href="/games" class="text-sm font-bold text-teal-700 hover:text-teal-800">← Kembali ke games</Link>
          <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ modeName }} · Level {{ attempt.level }}</h1>
          <p class="mt-1 text-sm text-slate-500">Selesaikan {{ questions.length }} soal sebelum waktu habis.</p>
        </div>
        <div class="flex items-center gap-3">
          <div class="rounded-2xl border border-teal-100 bg-teal-50 px-4 py-3 text-center text-teal-800">
            <span class="block text-xs font-bold uppercase tracking-wide">Skor saat ini</span>
            <span class="mt-1 block text-2xl font-extrabold">{{ livePoints }} PTS</span>
          </div>
          <div :class="['rounded-2xl border px-5 py-3 text-center', secondsLeft <= 30 ? 'border-red-200 bg-red-50 text-red-700' : 'border-teal-100 bg-teal-50 text-teal-800']">
            <span class="block text-xs font-bold uppercase tracking-wide">Sisa waktu</span>
            <span class="mt-1 block font-mono text-2xl font-extrabold" role="timer" aria-live="polite">{{ timerText }}</span>
          </div>
        </div>
      </header>

      <section v-if="attempt.mode === 'kuis' && currentQuizQuestion" class="space-y-5">
        <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div class="mb-4 flex items-center justify-between">
            <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-700">Soal {{ activeQuestion + 1 }} dari {{ questions.length }}</span>
            <span class="text-xs font-semibold text-slate-400">+10 benar · −2 salah</span>
          </div>
          <h2 class="text-lg font-bold leading-7 text-slate-900">{{ currentQuizQuestion.prompt }}</h2>
          <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <button
              v-for="([key, option], optionIndex) in Object.entries(currentQuizQuestion.options)"
              :key="key"
              type="button"
              :disabled="submitted || checkingAnswer || quizFeedback !== null"
              :aria-pressed="form.answers[currentQuizQuestion.position] === key"
              :class="[
                'flex items-center gap-3 rounded-xl border p-4 text-left text-sm font-medium transition',
                quizFeedback && key === quizFeedback.correctAnswer ? 'border-emerald-500 bg-emerald-50 text-emerald-900' :
                  quizFeedback && key === quizFeedback.selectedAnswer && !quizFeedback.isCorrect ? 'border-red-500 bg-red-50 text-red-900' :
                    form.answers[currentQuizQuestion.position] === key ? 'border-teal-500 bg-teal-50 text-teal-900' : 'border-slate-200 hover:border-teal-300',
              ]"
              @click="chooseQuizAnswer(key)"
            >
              <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold uppercase text-slate-600">{{ String.fromCharCode(65 + optionIndex) }}</span>
              {{ option }}
            </button>
          </div>
          <p v-if="checkingAnswer" class="mt-4 text-sm font-semibold text-slate-500" role="status">Memeriksa jawaban…</p>
          <p
            v-else-if="quizFeedback"
            class="mt-4 rounded-xl p-3 text-sm font-semibold"
            :class="quizFeedback.isSkipped ? 'bg-slate-100 text-slate-700' : quizFeedback.isCorrect ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800'"
            role="status"
            aria-live="polite"
          >
            {{ quizFeedback.isSkipped ? 'Soal dilewati. Nilai untuk soal ini 0 PTS.' : quizFeedback.isCorrect ? 'Benar! +10 PTS.' : `Belum tepat. Jawaban yang benar: ${currentQuizQuestion.options[quizFeedback.correctAnswer]}.` }}
            <span v-if="!quizFeedback.isSkipped" class="ml-1">Soal berikutnya sebentar lagi…</span>
          </p>
          <p v-if="quizError" class="mt-4 text-sm font-semibold text-red-600" role="alert">{{ quizError }}</p>
          <button
            v-if="!quizFeedback && !checkingAnswer"
            type="button"
            class="mt-4 text-sm font-semibold text-slate-500 underline decoration-slate-300 underline-offset-4 hover:text-slate-700"
            @click="skipQuizQuestion"
          >
            Lewati soal (0 PTS)
          </button>
        </article>
      </section>

      <section v-else-if="attempt.mode === 'tts'" class="space-y-6">
        <div class="rounded-2xl border border-teal-100 bg-teal-50 p-4">
          <h2 class="font-bold uppercase tracking-wide text-teal-900">Teka-Teki Silang</h2>
          <p class="mt-1 text-sm text-teal-800">Pilih petunjuk, lalu isi satu huruf per kotak. Huruf pada kotak perpotongan dipakai bersama.</p>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
          <div
            role="grid"
            :aria-rowcount="crossword.rows"
            :aria-colcount="crossword.columns"
            class="mx-auto grid w-max"
            :style="{
              gridTemplateColumns: `repeat(${crossword.columns}, 2.25rem)`,
              gridTemplateRows: `repeat(${crossword.rows}, 2.25rem)`,
            }"
          >
            <div
              v-for="cell in crossword.cells"
              :key="cell.key"
              role="gridcell"
              :style="{ gridColumn: cell.column + 1, gridRow: cell.row + 1 }"
              class="relative border border-slate-400 bg-white"
            >
              <span v-if="cell.number" class="pointer-events-none absolute left-0.5 top-0 text-[9px] leading-none text-slate-500">
                {{ cell.number }}
              </span>
              <input
                :id="`crossword-cell-${cell.key.replace(':', '-')}`"
                :aria-label="crosswordCellLabel(cell)"
                type="text"
                maxlength="1"
                autocomplete="off"
                autocapitalize="characters"
                :value="crosswordLetters[cell.key]"
                :disabled="submitted"
                class="h-full w-full border-0 bg-transparent p-0 pt-1 text-center text-sm font-bold uppercase text-slate-900 outline-none focus:ring-2 focus:ring-inset focus:ring-teal-500 disabled:opacity-100"
                @focus="selectEntryForCell(cell)"
                @click="selectCrosswordCell(cell)"
                @input="updateCrosswordLetter($event, cell)"
                @keydown.backspace="moveToPreviousCrosswordLetter($event, cell)"
              >
            </div>
          </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
          <section aria-labelledby="across-clues-title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 id="across-clues-title" class="mb-3 text-sm font-extrabold uppercase tracking-wider text-teal-800">Mendatar</h2>
            <div class="space-y-2">
              <button
                v-for="entry in acrossClues"
                :key="entry.position"
                type="button"
                :aria-pressed="activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction"
                :class="[
                  'flex w-full items-start gap-3 rounded-lg p-2 text-left text-sm transition',
                  activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction
                    ? 'bg-teal-50 text-teal-950'
                    : 'text-slate-700 hover:bg-slate-50',
                ]"
                @click="selectCrosswordEntry(entry)"
              >
                <span class="min-w-5 font-extrabold text-teal-700">{{ entry.number }}.</span>
                <span>
                  {{ entry.prompt }}
                  <span v-if="crosswordChecks[entry.position]?.checking" class="mt-1 block text-xs font-semibold text-slate-500">Memeriksa jawaban…</span>
                  <span v-else-if="crosswordChecks[entry.position]?.isCorrect === true" class="mt-1 block text-xs font-semibold text-emerald-700">Benar · +10 PTS</span>
                  <span v-else-if="crosswordChecks[entry.position]?.isCorrect === false" class="mt-1 block text-xs font-semibold text-red-700">Belum tepat · jawaban: {{ crosswordChecks[entry.position].correctAnswer }} · −2 PTS</span>
                  <span v-else-if="crosswordChecks[entry.position]?.error" class="mt-1 block text-xs font-semibold text-red-700">{{ crosswordChecks[entry.position].error }}</span>
                </span>
              </button>
            </div>
          </section>

          <section aria-labelledby="down-clues-title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 id="down-clues-title" class="mb-3 text-sm font-extrabold uppercase tracking-wider text-teal-800">Menurun</h2>
            <div class="space-y-2">
              <button
                v-for="entry in downClues"
                :key="entry.position"
                type="button"
                :aria-pressed="activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction"
                :class="[
                  'flex w-full items-start gap-3 rounded-lg p-2 text-left text-sm transition',
                  activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction
                    ? 'bg-teal-50 text-teal-950'
                    : 'text-slate-700 hover:bg-slate-50',
                ]"
                @click="selectCrosswordEntry(entry)"
              >
                <span class="min-w-5 font-extrabold text-teal-700">{{ entry.number }}.</span>
                <span>
                  {{ entry.prompt }}
                  <span v-if="crosswordChecks[entry.position]?.checking" class="mt-1 block text-xs font-semibold text-slate-500">Memeriksa jawaban…</span>
                  <span v-else-if="crosswordChecks[entry.position]?.isCorrect === true" class="mt-1 block text-xs font-semibold text-emerald-700">Benar · +10 PTS</span>
                  <span v-else-if="crosswordChecks[entry.position]?.isCorrect === false" class="mt-1 block text-xs font-semibold text-red-700">Belum tepat · jawaban: {{ crosswordChecks[entry.position].correctAnswer }} · −2 PTS</span>
                  <span v-else-if="crosswordChecks[entry.position]?.error" class="mt-1 block text-xs font-semibold text-red-700">{{ crosswordChecks[entry.position].error }}</span>
                </span>
              </button>
            </div>
          </section>
        </div>
      </section>

      <section v-else class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-5">
          <h2 class="text-lg font-bold text-slate-900">Temukan {{ questions.length }} pasangan</h2>
          <p class="mt-1 text-sm text-slate-500">Pilih dua kartu secara bergantian. Pasangan yang cocok akan tetap terbuka.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
          <button
            v-for="card in memoryCards"
            :key="card.id"
            type="button"
            :disabled="submitted || matchedPositions.includes(card.position) || flippedCards.length === 2"
            :aria-label="isCardVisible(card) ? card.text : 'Kartu tertutup'"
            :class="[
              'flex min-h-24 items-center justify-center rounded-2xl border p-3 text-center text-sm font-bold transition sm:min-h-32',
              isCardVisible(card) ? 'border-teal-300 bg-teal-50 text-teal-900' : 'border-slate-200 bg-slate-100 text-slate-400 hover:border-teal-300 hover:bg-teal-50',
            ]"
            @click="revealCard(card)"
          >
            {{ isCardVisible(card) ? card.text : '?' }}
          </button>
        </div>
        <p class="mt-4 text-sm font-semibold text-slate-600">Pasangan ditemukan: {{ matchedPositions.length }} / {{ questions.length }}</p>
      </section>

      <div class="mt-6 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
        <p v-if="form.errors.answers" class="text-sm text-red-600">{{ form.errors.answers }}</p>
        <p v-else class="text-xs text-slate-500">Jawaban yang belum diisi akan dihitung 0 PTS.</p>
        <button
          type="button"
          :disabled="submitted || form.processing"
          class="w-full rounded-xl bg-teal-600 px-6 py-3 font-bold text-white transition hover:bg-teal-700 disabled:cursor-wait disabled:bg-slate-300 sm:w-auto"
          @click="submitAnswers"
        >
          {{ submitted ? 'Mengirim hasil…' : 'Selesaikan level' }}
        </button>
      </div>
    </main>
  </App>
</template>
