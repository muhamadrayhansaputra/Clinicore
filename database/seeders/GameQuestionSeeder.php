<?php

namespace Database\Seeders;

use App\Models\GameLevel;
use App\Models\GameQuestion;
use App\Support\CrosswordGenerator;
use Illuminate\Database\Seeder;

class GameQuestionSeeder extends Seeder
{
    private const QUESTION_BANK = [
        1 => [
            ['term' => 'Femur', 'meaning' => 'Tulang paha', 'clue' => 'Tulang panjang terbesar yang membentuk paha.'],
            ['term' => 'Patella', 'meaning' => 'Tempurung lutut', 'clue' => 'Tulang sesamoid di bagian depan sendi lutut.'],
            ['term' => 'Tibia', 'meaning' => 'Tulang kering', 'clue' => 'Tulang tungkai bawah di sisi medial yang menahan beban tubuh.'],
            ['term' => 'Fibula', 'meaning' => 'Tulang betis', 'clue' => 'Tulang ramping di sisi lateral tungkai bawah.'],
            ['term' => 'Humerus', 'meaning' => 'Tulang lengan atas', 'clue' => 'Tulang panjang di antara bahu dan siku.'],
        ],
        2 => [
            ['term' => 'Clavicle', 'meaning' => 'Tulang selangka', 'clue' => 'Tulang yang menghubungkan sternum dengan scapula.'],
            ['term' => 'Scapula', 'meaning' => 'Tulang belikat', 'clue' => 'Tulang pipih berbentuk segitiga di bagian belakang bahu.'],
            ['term' => 'Sternum', 'meaning' => 'Tulang dada', 'clue' => 'Tulang pipih di tengah dada tempat sebagian tulang rusuk melekat.'],
            ['term' => 'Radius', 'meaning' => 'Tulang pengumpil', 'clue' => 'Tulang lengan bawah yang berada di sisi ibu jari.'],
            ['term' => 'Ulna', 'meaning' => 'Tulang hasta', 'clue' => 'Tulang lengan bawah yang berada di sisi jari kelingking.'],
        ],
        3 => [
            ['term' => 'Biceps brachii', 'meaning' => 'Otot depan lengan atas yang membantu menekuk siku', 'clue' => 'Otot dua kepala di bagian depan lengan atas yang membantu fleksi siku.'],
            ['term' => 'Triceps brachii', 'meaning' => 'Otot belakang lengan atas yang membantu meluruskan siku', 'clue' => 'Otot tiga kepala di bagian belakang lengan atas yang membantu ekstensi siku.'],
            ['term' => 'Deltoid', 'meaning' => 'Otot utama yang membentuk kontur bahu', 'clue' => 'Otot bahu yang berperan penting dalam abduksi lengan.'],
            ['term' => 'Gastrocnemius', 'meaning' => 'Otot betis yang membantu gerak plantar fleksi', 'clue' => 'Otot superfisial besar di betis yang membantu plantar fleksi kaki.'],
            ['term' => 'Diaphragm', 'meaning' => 'Otot utama yang berperan dalam inspirasi', 'clue' => 'Otot berbentuk kubah yang memisahkan rongga dada dan perut.'],
        ],
        4 => [
            ['term' => 'Heart', 'meaning' => 'Organ yang memompa darah ke seluruh tubuh', 'clue' => 'Organ berotot yang memompa darah melalui sistem peredaran darah.'],
            ['term' => 'Lungs', 'meaning' => 'Organ utama untuk pertukaran oksigen dan karbon dioksida', 'clue' => 'Sepasang organ pernapasan tempat pertukaran gas berlangsung.'],
            ['term' => 'Liver', 'meaning' => 'Organ yang menghasilkan empedu dan memproses berbagai zat', 'clue' => 'Organ besar di perut kanan atas yang menghasilkan empedu.'],
            ['term' => 'Kidney', 'meaning' => 'Organ yang menyaring darah dan membentuk urine', 'clue' => 'Organ berpasangan yang menyaring darah untuk membentuk urine.'],
            ['term' => 'Stomach', 'meaning' => 'Organ yang mencampur makanan dengan cairan pencernaan', 'clue' => 'Organ berongga yang mengaduk makanan setelah ditelan.'],
        ],
        5 => [
            ['term' => 'Cerebrum', 'meaning' => 'Bagian otak besar untuk fungsi kognitif dan gerak sadar', 'clue' => 'Bagian terbesar otak yang berperan dalam fungsi kognitif dan gerak sadar.'],
            ['term' => 'Cerebellum', 'meaning' => 'Bagian otak yang membantu koordinasi dan keseimbangan', 'clue' => 'Bagian otak belakang yang membantu koordinasi gerak dan keseimbangan.'],
            ['term' => 'Medulla oblongata', 'meaning' => 'Bagian batang otak yang mengatur fungsi vital otomatis', 'clue' => 'Bagian batang otak yang berperan mengatur napas dan denyut jantung.'],
            ['term' => 'Spinal cord', 'meaning' => 'Jaringan saraf yang menghubungkan otak dengan tubuh', 'clue' => 'Jaringan saraf di dalam tulang belakang yang menghantarkan impuls.'],
            ['term' => 'Retina', 'meaning' => 'Lapisan peka cahaya di bagian belakang mata', 'clue' => 'Lapisan mata yang memiliki fotoreseptor untuk menangkap cahaya.'],
        ],
        6 => [
            ['term' => 'Aorta', 'meaning' => 'Arteri terbesar yang membawa darah dari ventrikel kiri', 'clue' => 'Pembuluh arteri utama yang membawa darah keluar dari ventrikel kiri.'],
            ['term' => 'Vena cava', 'meaning' => 'Pembuluh balik besar yang membawa darah ke atrium kanan', 'clue' => 'Pembuluh balik besar yang mengalirkan darah sistemik ke atrium kanan.'],
            ['term' => 'Alveoli', 'meaning' => 'Kantung udara kecil tempat pertukaran gas di paru-paru', 'clue' => 'Kantung udara mikroskopis di paru-paru tempat pertukaran gas.'],
            ['term' => 'Pancreas', 'meaning' => 'Organ yang menghasilkan insulin dan enzim pencernaan', 'clue' => 'Organ yang menghasilkan insulin serta enzim untuk pencernaan.'],
            ['term' => 'Thyroid gland', 'meaning' => 'Kelenjar yang menghasilkan hormon tiroid', 'clue' => 'Kelenjar di leher yang menghasilkan hormon pengatur metabolisme.'],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(CrosswordGenerator $crosswordGenerator): void
    {
        foreach (self::QUESTION_BANK as $levelNumber => $questions) {
            $quizLevel = GameLevel::query()
                ->where('mode', 'kuis')
                ->where('level_number', $levelNumber)
                ->firstOrFail();
            $crosswordLevel = GameLevel::query()
                ->where('mode', 'tts')
                ->where('level_number', $levelNumber)
                ->firstOrFail();
            $memoryLevel = GameLevel::query()
                ->where('mode', 'memory')
                ->where('level_number', $levelNumber)
                ->firstOrFail();
            $terms = array_column($questions, 'term');

            foreach ($questions as $index => $question) {
                $position = $index + 1;
                $choices = array_values(array_filter(
                    $terms,
                    fn (string $term): bool => $term !== $question['term'],
                ));
                $offset = ($index + $levelNumber) % count($choices);
                $choices = array_merge(
                    array_slice($choices, $offset),
                    array_slice($choices, 0, $offset),
                );
                $choices = array_slice($choices, 0, 3);
                array_splice($choices, ($index + $levelNumber) % 4, 0, [$question['term']]);
                $answer = ['a', 'b', 'c', 'd'][array_search($question['term'], $choices, true)];
                $options = array_combine(['a', 'b', 'c', 'd'], $choices);

                GameQuestion::query()->firstOrCreate(
                    ['game_level_id' => $quizLevel->id, 'position' => $position],
                    [
                        'prompt' => 'Pilih istilah yang sesuai: '.$question['clue'],
                        'option_a' => $options['a'],
                        'option_b' => $options['b'],
                        'option_c' => $options['c'],
                        'option_d' => $options['d'],
                        'answer' => $answer,
                    ],
                );

                GameQuestion::query()->firstOrCreate(
                    ['game_level_id' => $crosswordLevel->id, 'position' => $position],
                    [
                        'prompt' => $question['clue'],
                        'answer' => $question['term'],
                    ],
                );

                GameQuestion::query()->firstOrCreate(
                    ['game_level_id' => $memoryLevel->id, 'position' => $position],
                    [
                        'prompt' => $question['term'],
                        'answer' => $question['meaning'],
                    ],
                );
            }

            $crosswordQuestions = $crosswordLevel->questions()->get();
            $defaultLayout = $crosswordGenerator->generateAutomatic($crosswordQuestions->map(fn (GameQuestion $question): array => [
                'position' => $question->position,
                'prompt' => $question->prompt,
                'answer' => $question->answer,
            ])->all());

            foreach ($defaultLayout['entries'] as $entry) {
                $question = $crosswordQuestions->firstWhere('position', $entry['position']);

                if (
                    $question !== null
                    && $question->crossword_direction === null
                    && $question->crossword_row === null
                    && $question->crossword_column === null
                ) {
                    $question->update([
                        'crossword_direction' => $entry['direction'],
                        'crossword_row' => $entry['row'] + 1,
                        'crossword_column' => $entry['column'] + 1,
                    ]);
                }
            }
        }
    }
}
