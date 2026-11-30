<?php

namespace Drupal\pantheon_secrets\Command;

use Drupal\pantheon_secrets\SecretsSyncer\SecretsSyncerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Sync Pantheon secrets with key entities, via the `dr` console.
 *
 * This is the Drupal core 11.4+ (`dr`, Drush 15) counterpart of
 * \Drupal\pantheon_secrets\Commands\PantheonSecretsCommands, which keeps
 * serving Drush 14 and earlier. Both delegate to the secrets syncer service.
 */
#[AsCommand(
  name: 'pantheon-secrets:sync',
  description: 'Sync Pantheon secrets with key entities.',
)]
class SyncCommand extends Command {

  /**
   * SyncCommand constructor.
   */
  public function __construct(
    protected SecretsSyncerInterface $secretsSyncer,
  ) {
    parent::__construct();
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $io = new SymfonyStyle($input, $output);

    try {
      $added = $this->secretsSyncer->sync();
    }
    catch (\Exception $e) {
      $io->error(sprintf('An error ocurred adding secrets: %s', $e->getMessage()));
      return Command::FAILURE;
    }

    if (empty($added)) {
      $io->note('No new secrets to sync.');
      return Command::SUCCESS;
    }

    $io->success(sprintf('Synced secrets: %s', implode(', ', $added)));
    return Command::SUCCESS;
  }

}
