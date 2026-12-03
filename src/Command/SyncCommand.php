<?php

namespace Drupal\pantheon_secrets\Command;

use Drupal\Core\Command\DrupalConsoleLogger;
use Drupal\pantheon_secrets\SecretsSyncer\SecretsSyncerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Logger\ConsoleLogger;
use Symfony\Component\Console\Output\ConsoleOutputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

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
    #[Autowire(service: 'pantheon_secrets.secrets_syncer')]
    protected SecretsSyncerInterface $secretsSyncer,
  ) {
    parent::__construct();
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $errorOutput = $output instanceof ConsoleOutputInterface ? $output->getErrorOutput() : $output;
    $logger = new ConsoleLogger($errorOutput, DrupalConsoleLogger::verbosityLevelMap());

    try {
      $added = $this->secretsSyncer->sync();
    }
    catch (\Exception $e) {
      $logger->error(sprintf('An error occurred adding secrets: %s', $e->getMessage()));
      return Command::FAILURE;
    }

    if (empty($added)) {
      $logger->notice('No new secrets to sync.');
      return Command::SUCCESS;
    }

    $logger->notice(sprintf('Synced secrets: %s', implode(', ', $added)));
    return Command::SUCCESS;
  }

}
