<?php

namespace App\Command;

use App\Service\QuizGenerator\Multiplication;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:quiz:init',
    description: 'Creates predefined Quizzes (like multiplication)',
)]
class QuizInitCommand extends Command
{
    public function __construct(private readonly Multiplication $generator)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->note('таблиця множення');
        $this->generator->generate();

        $io->success('готово');

        return Command::SUCCESS;
    }
}
