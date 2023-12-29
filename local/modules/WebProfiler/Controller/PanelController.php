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

namespace WebProfiler\Controller;

use Propel\Runtime\Propel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Profiler\Profiler;
use Twig\Environment;
use WebProfiler\DataCollector\PropelDataCollector;

class PanelController extends AbstractController
{
    public function __construct(
        private readonly Environment $twig
    ) {
    }

    /**
     * Renders the profiler panel for the given token.
     *
     * @param string $token      The profiler token
     * @param string $connection The connection name
     *
     * @return string A Response instance
     */
    public function explainAction(string $token, string $connection, int $query, Profiler $profiler): string
    {
        $profiler->disable();

        $profile = $profiler->loadProfile($token);

        /** @var PropelDataCollector $propelDataCollector */
        $propelDataCollector = $profile->getCollector('propel');
        $queries = $propelDataCollector->getQueries();

        if (!isset($queries[$query])) {
            return new Response('This query does not exist.');
        }

        // Open the connection
        $con = Propel::getConnection($connection);

        try {
            $dataFetcher = $con->query('EXPLAIN '.$queries[$query]['sql']);
            $results = [];
            while ($results[] = $dataFetcher->fetch(\PDO::FETCH_ASSOC)) {
            }
        } catch (\Exception $e) {
            return new Response('<div class="error">This query cannot be explained.</div>');
        }

        return $this->twig->render(
            '@WebProfilerModule/propel/panel/explain.html.twig',
            [
                'data' => $results,
                'query' => $query,
            ]
        );
    }
}
