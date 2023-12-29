<?php

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Thelia\Core\Propel\Logger;

use Psr\Log\LoggerInterface;
use Psr\Log\LoggerTrait;
use Symfony\Component\Stopwatch\Stopwatch;
use Symfony\Component\VarDumper\Caster\TraceStub;
use Symfony\Component\VarDumper\Cloner\Data;

class PropelLogger implements LoggerInterface
{
    use LoggerTrait;

    /** @var array<int, array{sql: string, connection: string, time: int|float, memory: int, trace: TraceStub}> */
    protected array $queries = [];

    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly Stopwatch $stopwatch
    ) {
    }

    /**
     * Logs with an arbitrary level.
     *
     * @param string       $message
     * @param array<mixed> $context
     */
    public function log($level, $message, array $context = []): void
    {
        $add = true;
        $trace = debug_backtrace();

        $watch = 'Propel Query '.(\count($this->queries) + 1);
        if (!$this->stopwatch->isStarted('propel')) {
            $event = $this->stopwatch->start($watch, 'propel');
        } else {
            $event = $this->stopwatch->stop($watch);
            $add = false;
        }

        // $trace[2] has no 'object' key if an exception is thrown while executing a query
        if (isset($event, $trace[2]['object']) && $add) {
            $connection = $trace[2]['object'];

            $this->queries[] = [
                'sql' => $message,
                'connection' => $connection->getName(),
                'time' => $event->getDuration() / 1000,
                'memory' => $event->getMemory(),
                'trace' => new Data($trace),
            ];
        }

        $this->logger->log($level, $message, $context);
    }

    /**
     * @return array<int, array{sql: string, connection: string, time: int|float, memory: int, trace: TraceStub}>
     */
    public function getQueries(): array
    {
        return $this->queries;
    }
}
