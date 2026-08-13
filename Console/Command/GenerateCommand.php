<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Console\Command;

use MB\ProductKeywords\Api\JobManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateCommand extends Command
{
    private const OPTION_FORCE = 'force';
    private const OPTION_PRODUCT_ID = 'product-id';
    private const OPTION_SYNC = 'sync';

    public function __construct(private readonly JobManagerInterface $jobManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('mb:product-keywords:generate')
            ->setDescription('Queue product keyword generation.')
            ->addOption(self::OPTION_FORCE, 'f', InputOption::VALUE_NONE, 'Force regeneration.')
            ->addOption(self::OPTION_PRODUCT_ID, null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Product ID.')
            ->addOption(self::OPTION_SYNC, null, InputOption::VALUE_NONE, 'Process queued batches synchronously.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $productIds = array_values(array_filter(array_map('intval', (array)$input->getOption(self::OPTION_PRODUCT_ID))));
        $jobId = $this->jobManager->create(
            $input->getOption(self::OPTION_FORCE) ? 'force_regenerate' : 'generate',
            'cli',
            ['force' => (bool)$input->getOption(self::OPTION_FORCE), 'product_ids' => $productIds]
        );
        $output->writeln(sprintf('<info>Created job #%d.</info>', $jobId));
        if ($input->getOption(self::OPTION_SYNC)) {
            while ($this->jobManager->processNext()) {
                $output->writeln('<comment>Processed one batch.</comment>');
            }
        }

        return Command::SUCCESS;
    }
}
