<?php

class Graph
{
    private $graph;

    public function __construct()
    {
        $this->graph = [];
    }

    public function addEdge($source, $destination, $weight)
    {
        $this->graph[$source][$destination] = $weight;
        $this->graph[$destination][$source] = $weight;
    }

    public function dijkstra($start, $end)
    {
        $distances = [];
        $visited = [];
        $previous = [];

        $queue = new SplPriorityQueue();

        foreach ($this->graph as $vertex => $adj) {
            $distances[$vertex] = INF;
            $visited[$vertex] = false;
            $previous[$vertex] = null;

            foreach ($adj as $neighbor => $weight) {
                $queue->insert($neighbor, $weight);
            }
        }

        $distances[$start] = 0;
        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $current = $queue->extract();

            if ($visited[$current]) {
                continue;
            }

            $visited[$current] = true;

            foreach ($this->graph[$current] as $neighbor => $weight) {
                $alt = $distances[$current] + $weight;

                if ($alt < $distances[$neighbor]) {
                    $distances[$neighbor] = $alt;
                    $previous[$neighbor] = $current;
                    $queue->insert($neighbor, $alt);
                }
            }
        }

        $path = [];
        $current = $end;

        while ($current !== null) {
            $path[] = $current;
            $current = $previous[$current];
        }

        $path = array_reverse($path);

        return ['path' => $path, 'distance' => $distances[$end]];
    }
}

// Example usage for a bus booking system
$graph = new Graph();

// Add bus routes with weights (distances)
$graph->addEdge('Kathmandu', 'Pokhara', 13);
$graph->addEdge('Kathmandu', 'Itahari', 18);
$graph->addEdge('Pokhara', 'Nepalgunj', 61);
$graph->addEdge('Itahari', 'Nepalgunj', 30);
$graph->addEdge('Pokhara', 'Sindhupalchowk', 54);
$graph->addEdge('Nepalgunj', 'Sindhupalchowk', 34);

// Find the shortest path and distance between two cities
$result = $graph->dijkstra('Sindhupalchowk','Nepalgunj' );

// Display the result
echo "Shortest Path: " . implode(" -> ", $result['path']) . "\n";
echo "Shortest Distance: " . $result['distance'] . " units\n";
