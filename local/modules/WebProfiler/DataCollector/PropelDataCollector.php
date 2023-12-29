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

namespace WebProfiler\DataCollector;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\DataCollector\DataCollector;
use Symfony\Component\VarDumper\Caster\TraceStub;
use Symfony\Component\VarDumper\Cloner\Data;
use Thelia\Core\Propel\Logger\PropelLogger;

class PropelDataCollector extends DataCollector
{
    protected PropelLogger $logger;

    public function __construct(PropelLogger $logger)
    {
        $this->logger = $logger;
    }

    public function collect(Request $request, Response $response, \Throwable $exception = null): void
    {
        $this->data = [
            'queries' => $this->cloneVar($this->buildQueries()),
            'querycount' => $this->countQueries(),
        ];
    }

    /**
     * Returns the collector name.
     *
     * @return string the collector name
     */
    public function getName(): string
    {
        return 'propel';
    }

    /**
     * Returns queries.
     *
     * @return array<int, array{sql: string, connection: string, time: int|float, memory: int, trace: TraceStub}> Queries
     */
    public function getQueries(): array
    {
        return $this->data['queries'] instanceof Data
            ? $this->data['queries']->getValue(true)
            : $this->data['queries'];
    }

    /**
     * Returns the query count.
     *
     * @return int The query count
     */
    public function getQueryCount(): int
    {
        return $this->data['querycount'];
    }

    /**
     * Returns the total time of queries.
     *
     * @return float The total time of queries
     */
    public function getTime(): float
    {
        $time = .0;
        foreach ($this->data['queries'] as $query) {
            $time += (float) $query['time'];
        }

        return $time;
    }

    /**
     * Creates an array of Build objects.
     *
     * @return array<int, array{sql: string, connection: string, time: int|float, memory: int, trace: TraceStub}> An array of Build objects
     */
    private function buildQueries(): array
    {
        return $this->logger->getQueries();
    }

    /**
     * Count queries.
     *
     * @return int the number of queries
     */
    private function countQueries(): int
    {
        return \count($this->logger->getQueries());
    }

    public function reset(): void
    {
        $this->data = [];
    }
}
