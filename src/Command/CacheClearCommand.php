<?php

namespace App\Command;

use App\Service\CacheService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:cache:clear',
    description: 'Clears application caches',
)]
class CacheClearCommand extends Command
{
    private CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        parent::__construct();
        $this->cacheService = $cacheService;
    }

    protected function configure(): void
    {
        $this
            ->addOption('type', 't', InputOption::VALUE_REQUIRED, 'Type of cache to clear (project, site_data, query, user, all)')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $type = $input->getOption('type') ?? 'all';

        switch ($type) {
            case 'project':
                $this->cacheService->clearProjectCache();
                $io->success('Project cache cleared successfully.');
                break;
            case 'site_data':
                $this->cacheService->clearSiteDataCache();
                $io->success('Site data cache cleared successfully.');
                break;
            case 'query':
                $this->cacheService->clearQueryCache();
                $io->success('Query cache cleared successfully.');
                break;
            case 'user':
                $this->cacheService->clearUserCache();
                $io->success('User cache cleared successfully.');
                break;
            case 'all':
                $this->cacheService->clearProjectCache();
                $this->cacheService->clearSiteDataCache();
                $this->cacheService->clearQueryCache();
                $this->cacheService->clearUserCache();
                $io->success('All caches cleared successfully.');
                break;
            default:
                $io->error('Invalid cache type. Available types: project, site_data, query, user, all');
                return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}