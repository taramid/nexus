<?php

namespace App\Service\QuizGenerator;

use App\Entity\Question;
use App\Entity\Quiz;
use Doctrine\ORM\EntityManagerInterface;

readonly class Multiplication
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function generate(): void
    {
        // todo: ensure we don't have it yet

        $quiz = new Quiz();
        $quiz->setTitle('Множення');

        $this->entityManager->persist($quiz);

        for ($i = 2; $i <= 9; ++$i) {
            for ($j = 2; $j <= 9; ++$j) {

                $question = new Question();
                $question->setQuiz($quiz);
                $question->setText("$i * $j");

                $this->entityManager->persist($question);
            }
        }

        $this->entityManager->flush();
    }
}
