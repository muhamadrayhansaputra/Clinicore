<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import axios from 'axios'
import App from '../../Layouts/App.vue'

const props = defineProps({
  player: {
    type: Object,
    required: true,
  },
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

  return results.filter((isCorrect) => isCorrect === true).length * 10
    - results.filter((isCorrect) => isCorrect === null).length * 2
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
  quizResults.value[currentQuizQuestion.value.position] = null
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

  return `Kotak${cell.numbers.length ? ` nomor ${cell.numbers.join(' dan ')}` : ''}${clues.length ? `, ${clues.join(' dan ')}` : ''}`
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
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-4xl px-5 py-8 sm:px-6 sm:py-12">
        
        <!-- Header Sesi Permainan -->
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-[#EAE2D6] pb-6">
          <div>
            <Link
              href="/games"
              class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C85A4A] transition-colors hover:text-[#9E4234]"
            >
              <span>&larr;</span>
              <span>Kembali ke Arena</span>
            </Link>

            <h1
              class="mt-2.5 text-2xl font-normal tracking-tight text-[#2B241E] sm:text-3xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ modeName }} &middot; Level {{ attempt.level }}
            </h1>

            <div class="mt-2.5 flex items-center gap-2.5 text-xs font-medium text-[#7A6F64] sm:text-sm">
              <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-[#D48C7E] bg-[#FFFDFB] p-0.5">
                <img
                  v-if="player.profile_picture_url"
                  :src="player.profile_picture_url"
                  :alt="`Foto profil ${player.username}`"
                  class="h-full w-full rounded-full object-cover"
                >
                <span
                  v-else
                  class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-[11px] font-bold text-[#C85A4A]"
                >
                  {{ player.username.charAt(0).toUpperCase() }}
                </span>
              </div>
              <span>{{ player.username }} &middot; Selesaikan {{ questions.length }} soal sebelum waktu habis.</span>
            </div>
          </div>

          <!-- Kartu Skor & Sisa Waktu -->
          <div class="flex items-center gap-3">
            <div class="rounded-2xl border border-[#ECCDC4] bg-[#FDF2F0] px-4 py-3 text-center shadow-2xs">
              <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-[#9E4234]">
                Skor Saat Ini
              </span>
              <span
                class="mt-1 block text-2xl font-semibold text-[#C85A4A]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ livePoints }} PTS
              </span>
            </div>

            <div
              :class="[
                'rounded-2xl border px-5 py-3 text-center shadow-2xs transition-colors',
                secondsLeft <= 30
                  ? 'border-[#E07A6B] bg-[#FBEAE7] text-[#B53D2D]'
                  : 'border-[#E5E0F5] bg-[#F7F5FD] text-[#5C49B8]'
              ]"
            >
              <span class="block text-[10px] font-bold uppercase tracking-[0.18em] opacity-80">
                Sisa Waktu
              </span>
              <span
                class="mt-1 block font-mono text-2xl font-bold"
                role="timer"
                aria-live="polite"
              >
                {{ timerText }}
              </span>
            </div>
          </div>
        </header>

        <!-- MODE 1: KUIS PILIHAN GANDA -->
        <section v-if="attempt.mode === 'kuis' && currentQuizQuestion" class="space-y-5">
          <article class="rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8">
            <div class="mb-5 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
              <span class="rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-xs font-semibold text-[#9E4234]">
                Soal {{ activeQuestion + 1 }} dari {{ questions.length }}
              </span>
              <span class="text-xs font-medium text-[#8C7F72]">
                +10 benar &middot; 0 salah &middot; &minus;2 kosong
              </span>
            </div>

            <h2
              class="text-xl font-normal leading-relaxed text-[#2B241E] sm:text-2xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ currentQuizQuestion.prompt }}
            </h2>

            <div class="mt-6 grid gap-3.5 sm:grid-cols-2">
              <button
                v-for="([key, option], optionIndex) in Object.entries(currentQuizQuestion.options)"
                :key="key"
                type="button"
                :disabled="submitted || checkingAnswer || quizFeedback !== null"
                :aria-pressed="form.answers[currentQuizQuestion.position] === key"
                :class="[
                  'group flex items-center gap-3.5 rounded-2xl border p-4 text-left text-sm font-medium transition-all duration-200',
                  quizFeedback && key === quizFeedback.correctAnswer
                    ? 'border-[#8CB89F] bg-[#EAF4EE] text-[#264D38]'
                    : quizFeedback && key === quizFeedback.selectedAnswer && !quizFeedback.isCorrect
                      ? 'border-[#E07A6B] bg-[#FBEAE7] text-[#8F3124]'
                      : form.answers[currentQuizQuestion.position] === key
                        ? 'border-[#E07A6B] bg-[#FDF2F0] text-[#2B241E]'
                        : 'border-[#EAE2D6] bg-[#FAF6F0]/50 text-[#2B241E] hover:border-[#ECCDC4] hover:bg-[#FDF7F5]',
                ]"
                @click="chooseQuizAnswer(key)"
              >
                <span
                  :class="[
                    'flex h-8 w-8 shrink-0 items-center justify-center rounded-full border text-xs font-bold uppercase transition-colors',
                    quizFeedback && key === quizFeedback.correctAnswer
                      ? 'border-[#8CB89F] bg-[#FFFDFB] text-[#264D38]'
                      : quizFeedback && key === quizFeedback.selectedAnswer && !quizFeedback.isCorrect
                        ? 'border-[#E07A6B] bg-[#FFFDFB] text-[#8F3124]'
                        : 'border-[#DFD5C7] bg-[#FFFDFB] text-[#6B6054] group-hover:border-[#ECCDC4] group-hover:text-[#C85A4A]'
                  ]"
                >
                  {{ String.fromCharCode(65 + optionIndex) }}
                </span>
                <span class="leading-snug">{{ option }}</span>
              </button>
            </div>

            <p v-if="checkingAnswer" class="mt-5 text-sm font-medium text-[#7A6F64]" role="status">
              Memeriksa jawaban…
            </p>

            <div
              v-else-if="quizFeedback"
              class="mt-5 rounded-2xl border p-4 text-sm font-medium"
              :class="
                quizFeedback.isSkipped
                  ? 'border-[#E5DDD0] bg-[#FAF6F0] text-[#5C5346]'
                  : quizFeedback.isCorrect
                    ? 'border-[#B6D4C3] bg-[#EAF4EE] text-[#264D38]'
                    : 'border-[#ECCDC4] bg-[#FBEAE7] text-[#8F3124]'
              "
              role="status"
              aria-live="polite"
            >
              {{ quizFeedback.isSkipped ? 'Soal dilewati. Nilai untuk soal ini −2 PTS.' : quizFeedback.isCorrect ? 'Benar! +10 PTS.' : `Belum tepat. Nilai untuk soal ini 0 PTS. Jawaban yang benar: ${currentQuizQuestion.options[quizFeedback.correctAnswer]}.` }}
              <span v-if="!quizFeedback.isSkipped" class="ml-1 opacity-85">Soal berikutnya sebentar lagi…</span>
            </div>

            <p v-if="quizError" class="mt-4 text-sm font-semibold text-[#C85A4A]" role="alert">
              {{ quizError }}
            </p>

            <div v-if="!quizFeedback && !checkingAnswer" class="mt-6 border-t border-[#F2ECE2] pt-4">
              <button
                type="button"
                class="text-xs font-semibold text-[#8C7F72] underline decoration-[#DFD5C7] underline-offset-4 transition-colors hover:text-[#2B241E]"
                @click="skipQuizQuestion"
              >
                Lewati soal (−2 PTS)
              </button>
            </div>
          </article>
        </section>

        <!-- MODE 2: TEKA-TEKI SILANG (TTS) -->
        <section v-else-if="attempt.mode === 'tts'" class="space-y-6">
          <div class="rounded-2xl border border-[#EDE2A6] bg-[#FCF5C7]/75 p-4 text-[#5C5346]">
            <h2
              class="text-base font-medium text-[#2B241E]"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Petunjuk Teka-Teki Silang
            </h2>
            <p class="mt-1 text-xs leading-relaxed">
              Pilih petunjuk di bawah, lalu isi satu huruf per kotak. Huruf pada kotak perpotongan dipakai bersama.
            </p>
          </div>

          <!-- Grid Kotak TTS -->
          <div class="overflow-x-auto rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-5 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-7">
            <div
              role="grid"
              :aria-rowcount="crossword.rows"
              :aria-colcount="crossword.columns"
              class="mx-auto grid w-max"
              :style="{
                gridTemplateColumns: `repeat(${crossword.columns}, 2.35rem)`,
                gridTemplateRows: `repeat(${crossword.rows}, 2.35rem)`,
              }"
            >
              <div
                v-for="cell in crossword.cells"
                :key="cell.key"
                role="gridcell"
                :style="{ gridColumn: cell.column + 1, gridRow: cell.row + 1 }"
                class="relative border border-[#8C7F72] bg-[#FFFDFB]"
              >
                <span v-if="cell.numbers.length" class="pointer-events-none absolute left-1 top-0.5 text-[9px] font-bold leading-none text-[#8C7F72]">
                  {{ cell.numbers.join('/') }}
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
                  class="h-full w-full border-0 bg-transparent p-0 pt-1 text-center text-sm font-bold uppercase text-[#2B241E] outline-none focus:bg-[#FDF2F0]/60 focus:ring-2 focus:ring-inset focus:ring-[#E07A6B] disabled:opacity-100"
                  @focus="selectEntryForCell(cell)"
                  @click="selectCrosswordCell(cell)"
                  @input="updateCrosswordLetter($event, cell)"
                  @keydown.backspace="moveToPreviousCrosswordLetter($event, cell)"
                >
              </div>
            </div>
          </div>

          <!-- Daftar Petunjuk Mendatar & Menurun -->
          <div class="grid gap-6 md:grid-cols-2">
            <section aria-labelledby="across-clues-title" class="rounded-[24px] border border-[#EAE2D6] bg-[#FFFDFB] p-5 shadow-[0_4px_20px_rgba(43,36,30,0.02)]">
              <h2
                id="across-clues-title"
                class="mb-3 border-b border-[#F2ECE2] pb-2.5 text-xs font-bold uppercase tracking-[0.18em] text-[#C85A4A]"
              >
                Mendatar
              </h2>
              <div class="space-y-2">
                <button
                  v-for="entry in acrossClues"
                  :key="entry.position"
                  type="button"
                  :aria-pressed="activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction"
                  :class="[
                    'flex w-full items-start gap-3 rounded-xl p-2.5 text-left text-sm transition-colors',
                    activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction
                      ? 'bg-[#FDF2F0] text-[#2B241E]'
                      : 'text-[#52483F] hover:bg-[#FAF6F0]',
                  ]"
                  @click="selectCrosswordEntry(entry)"
                >
                  <span class="min-w-5 font-bold text-[#C85A4A]">{{ entry.number }}.</span>
                  <span>
                    {{ entry.prompt }}
                    <span v-if="crosswordChecks[entry.position]?.checking" class="mt-1 block text-xs font-medium text-[#8C7F72]">Memeriksa jawaban…</span>
                    <span v-else-if="crosswordChecks[entry.position]?.isCorrect === true" class="mt-1 block text-xs font-semibold text-[#2E6F4E]">Benar &middot; +10 PTS</span>
                    <span v-else-if="crosswordChecks[entry.position]?.isCorrect === false" class="mt-1 block text-xs font-semibold text-[#B53D2D]">Belum tepat &middot; 0 PTS &middot; jawaban: {{ crosswordChecks[entry.position].correctAnswer }}</span>
                    <span v-else-if="crosswordChecks[entry.position]?.error" class="mt-1 block text-xs font-semibold text-[#B53D2D]">{{ crosswordChecks[entry.position].error }}</span>
                  </span>
                </button>
              </div>
            </section>

            <section aria-labelledby="down-clues-title" class="rounded-[24px] border border-[#EAE2D6] bg-[#FFFDFB] p-5 shadow-[0_4px_20px_rgba(43,36,30,0.02)]">
              <h2
                id="down-clues-title"
                class="mb-3 border-b border-[#F2ECE2] pb-2.5 text-xs font-bold uppercase tracking-[0.18em] text-[#6E59CF]"
              >
                Menurun
              </h2>
              <div class="space-y-2">
                <button
                  v-for="entry in downClues"
                  :key="entry.position"
                  type="button"
                  :aria-pressed="activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction"
                  :class="[
                    'flex w-full items-start gap-3 rounded-xl p-2.5 text-left text-sm transition-colors',
                    activeCrosswordEntry?.position === entry.position && activeCrosswordEntry?.direction === entry.direction
                      ? 'bg-[#F7F5FD] text-[#2B241E]'
                      : 'text-[#52483F] hover:bg-[#FAF6F0]',
                  ]"
                  @click="selectCrosswordEntry(entry)"
                >
                  <span class="min-w-5 font-bold text-[#6E59CF]">{{ entry.number }}.</span>
                  <span>
                    {{ entry.prompt }}
                    <span v-if="crosswordChecks[entry.position]?.checking" class="mt-1 block text-xs font-medium text-[#8C7F72]">Memeriksa jawaban…</span>
                    <span v-else-if="crosswordChecks[entry.position]?.isCorrect === true" class="mt-1 block text-xs font-semibold text-[#2E6F4E]">Benar &middot; +10 PTS</span>
                    <span v-else-if="crosswordChecks[entry.position]?.isCorrect === false" class="mt-1 block text-xs font-semibold text-[#B53D2D]">Belum tepat &middot; 0 PTS &middot; jawaban: {{ crosswordChecks[entry.position].correctAnswer }}</span>
                    <span v-else-if="crosswordChecks[entry.position]?.error" class="mt-1 block text-xs font-semibold text-[#B53D2D]">{{ crosswordChecks[entry.position].error }}</span>
                  </span>
                </button>
              </div>
            </section>
          </div>
        </section>

        <!-- MODE 3: MEMORY CARD -->
        <section v-else class="rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8">
          <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-[#F2ECE2] pb-4">
            <div>
              <h2
                class="text-xl font-normal text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                Temukan {{ questions.length }} Pasangan Anatomi
              </h2>
              <p class="mt-1 text-xs text-[#7A6F64]">
                Pilih dua kartu secara bergantian. Pasangan yang cocok akan tetap terbuka.
              </p>
            </div>

            <span class="rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-xs font-semibold text-[#9E4234]">
              Cocok: {{ matchedPositions.length }} / {{ questions.length }}
            </span>
          </div>

          <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-5">
            <button
              v-for="card in memoryCards"
              :key="card.id"
              type="button"
              :disabled="submitted || matchedPositions.includes(card.position) || flippedCards.length === 2"
              :aria-label="isCardVisible(card) ? card.text : 'Kartu tertutup'"
              :class="[
                'flex min-h-24 items-center justify-center rounded-2xl border p-3.5 text-center transition-all duration-200 sm:min-h-32',
                isCardVisible(card)
                  ? 'border-[#E07A6B] bg-[#FDF2F0] text-sm font-semibold text-[#2B241E] shadow-2xs'
                  : 'border-[#E5DDD0] bg-[#FAF6F0] text-2xl font-normal text-[#B5A898] hover:-translate-y-0.5 hover:border-[#ECCDC4] hover:bg-[#FDF7F5] hover:text-[#C85A4A]',
              ]"
              :style="!isCardVisible(card) ? 'font-family: \'Playfair Display\', \'Georgia\', serif;' : ''"
              @click="revealCard(card)"
            >
              {{ isCardVisible(card) ? card.text : '?' }}
            </button>
          </div>
        </section>

        <!-- Bar Aksi Bawah -->
        <div class="mt-7 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
          <p v-if="form.errors.answers" class="text-sm font-medium text-[#C85A4A]">
            {{ form.errors.answers }}
          </p>
          <p v-else class="text-xs text-[#8C7F72]">
            Jawaban yang belum diisi akan dihitung −2 PTS saat sesi diselesaikan.
          </p>

          <button
            type="button"
            :disabled="submitted || form.processing"
            class="w-full rounded-full bg-[#2B241E] px-7 py-3.5 text-sm font-semibold text-[#FFFDFB] shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A] disabled:translate-y-0 disabled:cursor-wait disabled:bg-[#DFD5C7] disabled:text-[#9A8C7E] disabled:shadow-none sm:w-auto"
            @click="submitAnswers"
          >
            {{ submitted ? 'Mengirim hasil…' : 'Selesaikan Level' }}
          </button>
        </div>

      </main>
    </div>
  </App>
</template>
