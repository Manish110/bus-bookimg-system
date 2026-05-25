document.addEventListener('DOMContentLoaded', function () {
    // Initialize the graph
    var graph = new Graph();

    // Add bus routes with weights (distances)
    graph.addEdge('Kathmandu', 'Pokhara', 13);
    graph.addEdge('Kathmandu', 'Itahari', 18);
    graph.addEdge('Pokhara', 'Nepalgunj', 61);
    graph.addEdge('Itahari', 'Nepalgunj', 30);
    graph.addEdge('Pokhara', 'Sindhupalchowk', 54);
    graph.addEdge('Nepalgunj', 'Sindhupalchowk', 34);

    // Function to find and display the shortest path
    window.findShortestPath = function () {
        var startLocation = document.getElementById('startLocation').value;
        var endLocation = document.getElementById('endLocation').value;

        // Find the shortest path and distance between two cities
        var result = graph.dijkstra(startLocation, endLocation);

        // Display the result
        var resultDiv = document.getElementById('result');
        resultDiv.innerHTML = "Shortest Path: " + result.path.join(" -> ") + "<br>Shortest Distance: " + result.distance + " units";
    };
});
