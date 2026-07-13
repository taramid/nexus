<?php

namespace App\Service\QuizGenerator;

use App\Entity\Question;
use App\Entity\Quiz;
use Doctrine\ORM\EntityManagerInterface;

readonly class Square
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function generate(): void
    {
        // todo: ensure we don't have it yet

        $quiz = new Quiz();
        $quiz->setTitle('Квадрати');

        $this->entityManager->persist($quiz);

        for ($i = 11; $i <= 29; ++$i) {

            $question = new Question();
            $question->setQuiz($quiz);
            $question->setText("$i * $i");

            $this->entityManager->persist($question);
        }

        $this->entityManager->flush();
    }
}
