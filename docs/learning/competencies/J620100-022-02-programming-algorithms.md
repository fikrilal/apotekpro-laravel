# J.620100.022.02 - Mengimplementasikan Algoritma Pemrograman

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan algoritma pemrograman yang efisien dan optimal dalam pengembangan aplikasi. Meliputi penerapan algoritma sorting, searching, mathematical calculations, data processing, optimization techniques, dan algorithm complexity analysis untuk memecahkan masalah bisnis secara efektif.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan algoritma sorting dan searching yang tepat
-   ✅ Menerapkan algoritma mathematical dan statistical calculations
-   ✅ Menggunakan algoritma optimization untuk performance improvement
-   ✅ Mengimplementasikan algoritma data processing untuk business logic
-   ✅ Melakukan algorithm complexity analysis dan optimization
-   ✅ Menerapkan algoritma pattern matching dan text processing

## 🧮 **Implementasi Programming Algorithms di ApotekPro**

### **1. Sorting Algorithms Implementation**

#### **📊 Advanced Sorting untuk Data Processing**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/DataSortingService.php`

```php
// app/Services/DataSortingService.php
<?php

namespace App\Services;

use App\Models\Drug;
use App\Models\Purchase;

class DataSortingService
{
    /**
     * MERGE SORT implementation untuk large datasets
     * Time Complexity: O(n log n), Space Complexity: O(n)
     */
    public function mergeSortDrugsByPopularity(array $drugs): array
    {
        if (count($drugs) <= 1) {
            return $drugs;
        }

        $middle = floor(count($drugs) / 2);
        $left = array_slice($drugs, 0, $middle);
        $right = array_slice($drugs, $middle);

        // RECURSIVE divide
        $left = $this->mergeSortDrugsByPopularity($left);
        $right = $this->mergeSortDrugsByPopularity($right);

        // MERGE sorted arrays
        return $this->mergeDrugArrays($left, $right);
    }

    /**
     * MERGE helper untuk merge sort
     */
    private function mergeDrugArrays(array $left, array $right): array
    {
        $result = [];
        $leftIndex = 0;
        $rightIndex = 0;

        // MERGE while both arrays have elements
        while ($leftIndex < count($left) && $rightIndex < count($right)) {
            if ($left[$leftIndex]['sales_count'] >= $right[$rightIndex]['sales_count']) {
                $result[] = $left[$leftIndex];
                $leftIndex++;
            } else {
                $result[] = $right[$rightIndex];
                $rightIndex++;
            }
        }

        // ADD remaining elements
        while ($leftIndex < count($left)) {
            $result[] = $left[$leftIndex];
            $leftIndex++;
        }

        while ($rightIndex < count($right)) {
            $result[] = $right[$rightIndex];
            $rightIndex++;
        }

        return $result;
    }

    /**
     * QUICK SORT untuk in-memory sorting
     * Average Time Complexity: O(n log n), Worst: O(n²)
     */
    public function quickSortDrugsByPrice(array $drugs, int $low = 0, int $high = null): array
    {
        if ($high === null) {
            $high = count($drugs) - 1;
        }

        if ($low < $high) {
            // PARTITION and get pivot index
            $pivotIndex = $this->partitionByPrice($drugs, $low, $high);

            // RECURSIVE sort elements before and after partition
            $drugs = $this->quickSortDrugsByPrice($drugs, $low, $pivotIndex - 1);
            $drugs = $this->quickSortDrugsByPrice($drugs, $pivotIndex + 1, $high);
        }

        return $drugs;
    }

    /**
     * PARTITION helper untuk quick sort
     */
    private function partitionByPrice(array &$drugs, int $low, int $high): int
    {
        $pivot = $drugs[$high]['harga']; // Choose last element as pivot
        $i = $low - 1; // Index of smaller element

        for ($j = $low; $j < $high; $j++) {
            // If current element is smaller than or equal to pivot
            if ($drugs[$j]['harga'] <= $pivot) {
                $i++;
                // SWAP elements
                $temp = $drugs[$i];
                $drugs[$i] = $drugs[$j];
                $drugs[$j] = $temp;
            }
        }

        // SWAP pivot with element at i+1
        $temp = $drugs[$i + 1];
        $drugs[$i + 1] = $drugs[$high];
        $drugs[$high] = $temp;

        return $i + 1;
    }

    /**
     * HEAP SORT untuk priority-based sorting
     * Time Complexity: O(n log n), Space Complexity: O(1)
     */
    public function heapSortDrugsByUrgency(array $drugs): array
    {
        $n = count($drugs);

        // BUILD max heap
        for ($i = floor($n / 2) - 1; $i >= 0; $i--) {
            $drugs = $this->heapifyByUrgency($drugs, $n, $i);
        }

        // EXTRACT elements from heap one by one
        for ($i = $n - 1; $i > 0; $i--) {
            // MOVE current root to end
            $temp = $drugs[0];
            $drugs[0] = $drugs[$i];
            $drugs[$i] = $temp;

            // CALL heapify on reduced heap
            $drugs = $this->heapifyByUrgency($drugs, $i, 0);
        }

        return $drugs;
    }

    /**
     * HEAPIFY helper untuk heap sort
     */
    private function heapifyByUrgency(array &$drugs, int $n, int $i): array
    {
        $largest = $i; // Initialize largest as root
        $left = 2 * $i + 1; // Left child
        $right = 2 * $i + 2; // Right child

        // If left child is larger than root
        if ($left < $n && $drugs[$left]['urgency_score'] > $drugs[$largest]['urgency_score']) {
            $largest = $left;
        }

        // If right child is larger than largest so far
        if ($right < $n && $drugs[$right]['urgency_score'] > $drugs[$largest]['urgency_score']) {
            $largest = $right;
        }

        // If largest is not root
        if ($largest != $i) {
            $temp = $drugs[$i];
            $drugs[$i] = $drugs[$largest];
            $drugs[$largest] = $temp;

            // RECURSIVELY heapify affected sub-tree
            $drugs = $this->heapifyByUrgency($drugs, $n, $largest);
        }

        return $drugs;
    }
}
```

### **2. Searching Algorithms Implementation**

#### **🔍 Advanced Search Algorithms**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/SearchAlgorithmService.php`

```php
// app/Services/SearchAlgorithmService.php
<?php

namespace App\Services;

class SearchAlgorithmService
{
    /**
     * BINARY SEARCH untuk sorted arrays
     * Time Complexity: O(log n), Space Complexity: O(1)
     */
    public function binarySearchDrug(array $sortedDrugs, string $searchName): ?array
    {
        $left = 0;
        $right = count($sortedDrugs) - 1;

        while ($left <= $right) {
            $middle = floor(($left + $right) / 2);
            $comparison = strcmp($sortedDrugs[$middle]['nama'], $searchName);

            if ($comparison == 0) {
                return $sortedDrugs[$middle]; // Found
            } elseif ($comparison < 0) {
                $left = $middle + 1; // Search in right half
            } else {
                $right = $middle - 1; // Search in left half
            }
        }

        return null; // Not found
    }

    /**
     * INTERPOLATION SEARCH untuk uniformly distributed data
     * Time Complexity: O(log log n) average, O(n) worst case
     */
    public function interpolationSearchByPrice(array $sortedDrugs, float $targetPrice): ?array
    {
        $low = 0;
        $high = count($sortedDrugs) - 1;

        while ($low <= $high &&
               $targetPrice >= $sortedDrugs[$low]['harga'] &&
               $targetPrice <= $sortedDrugs[$high]['harga']) {

            // CALCULATE probe position using interpolation formula
            if ($sortedDrugs[$high]['harga'] == $sortedDrugs[$low]['harga']) {
                $probe = $low;
            } else {
                $probe = $low + floor(
                    (($targetPrice - $sortedDrugs[$low]['harga']) /
                     ($sortedDrugs[$high]['harga'] - $sortedDrugs[$low]['harga'])) *
                    ($high - $low)
                );
            }

            if ($sortedDrugs[$probe]['harga'] == $targetPrice) {
                return $sortedDrugs[$probe]; // Found
            } elseif ($sortedDrugs[$probe]['harga'] < $targetPrice) {
                $low = $probe + 1;
            } else {
                $high = $probe - 1;
            }
        }

        return null; // Not found
    }

    /**
     * KMP ALGORITHM untuk pattern searching dalam text
     * Time Complexity: O(n + m), Space Complexity: O(m)
     */
    public function kmpSearchInDescription(string $text, string $pattern): array
    {
        $textLength = strlen($text);
        $patternLength = strlen($pattern);
        $matches = [];

        if ($patternLength == 0) return $matches;

        // BUILD LPS (Longest Proper Prefix Suffix) array
        $lps = $this->buildLPSArray($pattern);

        $i = 0; // Index for text
        $j = 0; // Index for pattern

        while ($i < $textLength) {
            if ($text[$i] == $pattern[$j]) {
                $i++;
                $j++;
            }

            if ($j == $patternLength) {
                // PATTERN found at index i - j
                $matches[] = $i - $j;
                $j = $lps[$j - 1];
            } elseif ($i < $textLength && $text[$i] != $pattern[$j]) {
                if ($j != 0) {
                    $j = $lps[$j - 1];
                } else {
                    $i++;
                }
            }
        }

        return $matches;
    }

    /**
     * BUILD LPS array untuk KMP algorithm
     */
    private function buildLPSArray(string $pattern): array
    {
        $length = strlen($pattern);
        $lps = array_fill(0, $length, 0);
        $len = 0;
        $i = 1;

        while ($i < $length) {
            if ($pattern[$i] == $pattern[$len]) {
                $len++;
                $lps[$i] = $len;
                $i++;
            } else {
                if ($len != 0) {
                    $len = $lps[$len - 1];
                } else {
                    $lps[$i] = 0;
                    $i++;
                }
            }
        }

        return $lps;
    }

    /**
     * FUZZY SEARCH menggunakan Levenshtein Distance
     * Untuk handling typos dalam search
     */
    public function fuzzySearchDrugs(array $drugs, string $query, int $maxDistance = 2): array
    {
        $matches = [];

        foreach ($drugs as $drug) {
            $distance = $this->levenshteinDistance($query, $drug['nama']);

            if ($distance <= $maxDistance) {
                $matches[] = [
                    'drug' => $drug,
                    'distance' => $distance,
                    'similarity' => 1 - ($distance / max(strlen($query), strlen($drug['nama'])))
                ];
            }
        }

        // SORT by similarity (highest first)
        usort($matches, function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        return $matches;
    }

    /**
     * LEVENSHTEIN DISTANCE algorithm
     * Dynamic Programming approach
     */
    private function levenshteinDistance(string $str1, string $str2): int
    {
        $len1 = strlen($str1);
        $len2 = strlen($str2);

        // CREATE matrix
        $matrix = [];
        for ($i = 0; $i <= $len1; $i++) {
            $matrix[$i] = [];
            for ($j = 0; $j <= $len2; $j++) {
                $matrix[$i][$j] = 0;
            }
        }

        // INITIALIZE first row and column
        for ($i = 0; $i <= $len1; $i++) {
            $matrix[$i][0] = $i;
        }
        for ($j = 0; $j <= $len2; $j++) {
            $matrix[0][$j] = $j;
        }

        // FILL matrix using dynamic programming
        for ($i = 1; $i <= $len1; $i++) {
            for ($j = 1; $j <= $len2; $j++) {
                $cost = ($str1[$i-1] == $str2[$j-1]) ? 0 : 1;

                $matrix[$i][$j] = min(
                    $matrix[$i-1][$j] + 1,      // Deletion
                    $matrix[$i][$j-1] + 1,      // Insertion
                    $matrix[$i-1][$j-1] + $cost // Substitution
                );
            }
        }

        return $matrix[$len1][$len2];
    }
}
```

### **3. Mathematical & Statistical Algorithms**

#### **📈 Business Analytics Algorithms**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/StatisticalAnalysisService.php`

```php
// app/Services/StatisticalAnalysisService.php
<?php

namespace App\Services;

class StatisticalAnalysisService
{
    /**
     * MOVING AVERAGE algorithm untuk sales forecasting
     * Simple Moving Average (SMA)
     */
    public function calculateMovingAverage(array $salesData, int $window): array
    {
        $movingAverages = [];
        $dataCount = count($salesData);

        for ($i = $window - 1; $i < $dataCount; $i++) {
            $sum = 0;

            // CALCULATE sum for current window
            for ($j = $i - $window + 1; $j <= $i; $j++) {
                $sum += $salesData[$j]['amount'];
            }

            $movingAverages[] = [
                'date' => $salesData[$i]['date'],
                'moving_average' => $sum / $window,
                'actual_value' => $salesData[$i]['amount']
            ];
        }

        return $movingAverages;
    }

    /**
     * EXPONENTIAL MOVING AVERAGE untuk trend analysis
     * EMA = (Current Value × α) + (Previous EMA × (1 - α))
     */
    public function calculateExponentialMovingAverage(array $salesData, float $alpha = 0.3): array
    {
        $emaData = [];
        $previousEMA = $salesData[0]['amount']; // Initialize with first value

        foreach ($salesData as $index => $data) {
            if ($index == 0) {
                $ema = $data['amount'];
            } else {
                $ema = ($data['amount'] * $alpha) + ($previousEMA * (1 - $alpha));
            }

            $emaData[] = [
                'date' => $data['date'],
                'ema' => $ema,
                'actual_value' => $data['amount']
            ];

            $previousEMA = $ema;
        }

        return $emaData;
    }

    /**
     * LINEAR REGRESSION untuk sales prediction
     * y = ax + b
     */
    public function calculateLinearRegression(array $data): array
    {
        $n = count($data);
        $sumX = 0;
        $sumY = 0;
        $sumXY = 0;
        $sumXX = 0;

        // CALCULATE sums
        foreach ($data as $index => $point) {
            $x = $index; // Time index
            $y = $point['value'];

            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumXX += $x * $x;
        }

        // CALCULATE slope (a) and intercept (b)
        $a = ($n * $sumXY - $sumX * $sumY) / ($n * $sumXX - $sumX * $sumX);
        $b = ($sumY - $a * $sumX) / $n;

        // CALCULATE R-squared (coefficient of determination)
        $yMean = $sumY / $n;
        $ssTotal = 0;
        $ssResidual = 0;

        foreach ($data as $index => $point) {
            $x = $index;
            $y = $point['value'];
            $predictedY = $a * $x + $b;

            $ssTotal += pow($y - $yMean, 2);
            $ssResidual += pow($y - $predictedY, 2);
        }

        $rSquared = 1 - ($ssResidual / $ssTotal);

        return [
            'slope' => $a,
            'intercept' => $b,
            'r_squared' => $rSquared,
            'equation' => "y = {$a}x + {$b}"
        ];
    }

    /**
     * CORRELATION COEFFICIENT untuk relationship analysis
     * Pearson correlation coefficient
     */
    public function calculateCorrelation(array $dataX, array $dataY): float
    {
        $n = count($dataX);

        if ($n != count($dataY) || $n == 0) {
            throw new \InvalidArgumentException('Arrays must have the same non-zero length');
        }

        // CALCULATE means
        $meanX = array_sum($dataX) / $n;
        $meanY = array_sum($dataY) / $n;

        // CALCULATE correlation components
        $numerator = 0;
        $sumSquaredDeviationsX = 0;
        $sumSquaredDeviationsY = 0;

        for ($i = 0; $i < $n; $i++) {
            $deviationX = $dataX[$i] - $meanX;
            $deviationY = $dataY[$i] - $meanY;

            $numerator += $deviationX * $deviationY;
            $sumSquaredDeviationsX += $deviationX * $deviationX;
            $sumSquaredDeviationsY += $deviationY * $deviationY;
        }

        // AVOID division by zero
        $denominator = sqrt($sumSquaredDeviationsX * $sumSquaredDeviationsY);

        if ($denominator == 0) {
            return 0;
        }

        return $numerator / $denominator;
    }

    /**
     * STANDARD DEVIATION calculation
     */
    public function calculateStandardDeviation(array $data): float
    {
        $n = count($data);
        $mean = array_sum($data) / $n;

        $squaredDeviations = array_map(function($value) use ($mean) {
            return pow($value - $mean, 2);
        }, $data);

        $variance = array_sum($squaredDeviations) / $n;

        return sqrt($variance);
    }

    /**
     * PERCENTILE calculation
     */
    public function calculatePercentile(array $data, float $percentile): float
    {
        sort($data);
        $n = count($data);

        $index = ($percentile / 100) * ($n - 1);
        $lower = floor($index);
        $upper = ceil($index);

        if ($lower == $upper) {
            return $data[$lower];
        }

        $weight = $index - $lower;
        return $data[$lower] * (1 - $weight) + $data[$upper] * $weight;
    }
}
```

### **4. Optimization Algorithms**

#### **⚡ Performance Optimization Algorithms**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/OptimizationService.php`

```php
// app/Services/OptimizationService.php
<?php

namespace App\Services;

class OptimizationService
{
    /**
     * GREEDY ALGORITHM untuk inventory optimization
     * Maximize profit within stock constraints
     */
    public function optimizeInventorySelection(array $drugs, int $maxBudget): array
    {
        // CALCULATE profit-to-cost ratio untuk setiap drug
        $drugsWithRatio = array_map(function($drug) {
            $costPrice = $drug['harga'] * 0.7; // Assume 70% cost ratio
            $profitRatio = ($drug['harga'] - $costPrice) / $costPrice;

            return array_merge($drug, [
                'profit_ratio' => $profitRatio,
                'cost_price' => $costPrice
            ]);
        }, $drugs);

        // SORT by profit ratio (greedy choice)
        usort($drugsWithRatio, function($a, $b) {
            return $b['profit_ratio'] <=> $a['profit_ratio'];
        });

        $selectedDrugs = [];
        $totalCost = 0;

        // GREEDY selection
        foreach ($drugsWithRatio as $drug) {
            $drugCost = $drug['cost_price'] * $drug['recommended_quantity'];

            if ($totalCost + $drugCost <= $maxBudget) {
                $selectedDrugs[] = $drug;
                $totalCost += $drugCost;
            }
        }

        return [
            'selected_drugs' => $selectedDrugs,
            'total_cost' => $totalCost,
            'remaining_budget' => $maxBudget - $totalCost,
            'expected_profit' => $this->calculateExpectedProfit($selectedDrugs)
        ];
    }

    /**
     * KNAPSACK ALGORITHM untuk resource allocation
     * Dynamic Programming approach
     */
    public function knapsackResourceAllocation(array $resources, int $capacity): array
    {
        $n = count($resources);

        // CREATE DP table
        $dp = array_fill(0, $n + 1, array_fill(0, $capacity + 1, 0));

        // FILL DP table
        for ($i = 1; $i <= $n; $i++) {
            for ($w = 1; $w <= $capacity; $w++) {
                $weight = $resources[$i-1]['weight'];
                $value = $resources[$i-1]['value'];

                if ($weight <= $w) {
                    $dp[$i][$w] = max(
                        $dp[$i-1][$w], // Don't include current item
                        $dp[$i-1][$w - $weight] + $value // Include current item
                    );
                } else {
                    $dp[$i][$w] = $dp[$i-1][$w];
                }
            }
        }

        // BACKTRACK to find selected items
        $selectedItems = [];
        $w = $capacity;

        for ($i = $n; $i > 0; $i--) {
            if ($dp[$i][$w] != $dp[$i-1][$w]) {
                $selectedItems[] = $resources[$i-1];
                $w -= $resources[$i-1]['weight'];
            }
        }

        return [
            'max_value' => $dp[$n][$capacity],
            'selected_items' => array_reverse($selectedItems)
        ];
    }

    /**
     * DIJKSTRA'S ALGORITHM untuk shortest path
     * Untuk optimasi delivery routes
     */
    public function findShortestDeliveryRoute(array $graph, int $start, int $end): array
    {
        $vertices = count($graph);
        $distances = array_fill(0, $vertices, PHP_INT_MAX);
        $previous = array_fill(0, $vertices, -1);
        $visited = array_fill(0, $vertices, false);

        $distances[$start] = 0;

        for ($count = 0; $count < $vertices - 1; $count++) {
            // FIND minimum distance vertex
            $u = $this->findMinDistanceVertex($distances, $visited);
            $visited[$u] = true;

            // UPDATE distances to adjacent vertices
            for ($v = 0; $v < $vertices; $v++) {
                if (!$visited[$v] &&
                    $graph[$u][$v] != 0 &&
                    $distances[$u] != PHP_INT_MAX &&
                    $distances[$u] + $graph[$u][$v] < $distances[$v]) {

                    $distances[$v] = $distances[$u] + $graph[$u][$v];
                    $previous[$v] = $u;
                }
            }
        }

        // RECONSTRUCT path
        $path = [];
        $current = $end;

        while ($current != -1) {
            array_unshift($path, $current);
            $current = $previous[$current];
        }

        return [
            'path' => $path,
            'distance' => $distances[$end],
            'all_distances' => $distances
        ];
    }

    /**
     * HELPER untuk Dijkstra's algorithm
     */
    private function findMinDistanceVertex(array $distances, array $visited): int
    {
        $min = PHP_INT_MAX;
        $minIndex = -1;

        for ($v = 0; $v < count($distances); $v++) {
            if (!$visited[$v] && $distances[$v] <= $min) {
                $min = $distances[$v];
                $minIndex = $v;
            }
        }

        return $minIndex;
    }

    /**
     * GENETIC ALGORITHM untuk schedule optimization
     */
    public function optimizeWorkSchedule(array $employees, array $shifts, int $generations = 100): array
    {
        $populationSize = 50;
        $mutationRate = 0.1;

        // INITIALIZE population
        $population = $this->initializeSchedulePopulation($employees, $shifts, $populationSize);

        for ($generation = 0; $generation < $generations; $generation++) {
            // EVALUATE fitness
            $fitnessScores = array_map([$this, 'evaluateScheduleFitness'], $population);

            // SELECT parents
            $parents = $this->selectParents($population, $fitnessScores);

            // CREATE offspring through crossover
            $offspring = $this->performCrossover($parents);

            // MUTATE offspring
            $offspring = $this->performMutation($offspring, $mutationRate);

            // REPLACE population
            $population = $this->selectNextGeneration($population, $offspring, $fitnessScores);
        }

        // RETURN best schedule
        $fitnessScores = array_map([$this, 'evaluateScheduleFitness'], $population);
        $bestIndex = array_search(max($fitnessScores), $fitnessScores);

        return [
            'best_schedule' => $population[$bestIndex],
            'fitness_score' => $fitnessScores[$bestIndex],
            'generation' => $generations
        ];
    }

    private function calculateExpectedProfit(array $selectedDrugs): float
    {
        return array_sum(array_map(function($drug) {
            $profit = ($drug['harga'] - $drug['cost_price']) * $drug['recommended_quantity'];
            return $profit;
        }, $selectedDrugs));
    }
}
```

### **5. Data Processing Algorithms**

#### **🔄 Efficient Data Processing**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/DataProcessingService.php`

```php
// app/Services/DataProcessingService.php
<?php

namespace App\Services;

class DataProcessingService
{
    /**
     * MAP-REDUCE pattern untuk large dataset processing
     */
    public function mapReduceSalesAnalysis(array $salesData): array
    {
        // MAP phase: Transform data into key-value pairs
        $mappedData = $this->mapSalesData($salesData);

        // SHUFFLE phase: Group by key
        $shuffledData = $this->shuffleByCategory($mappedData);

        // REDUCE phase: Aggregate values
        $reducedData = $this->reduceSalesData($shuffledData);

        return $reducedData;
    }

    /**
     * MAP phase implementation
     */
    private function mapSalesData(array $salesData): array
    {
        $mapped = [];

        foreach ($salesData as $sale) {
            $key = $sale['category_id'];
            $value = [
                'revenue' => $sale['total_amount'],
                'quantity' => $sale['quantity'],
                'count' => 1
            ];

            $mapped[] = ['key' => $key, 'value' => $value];
        }

        return $mapped;
    }

    /**
     * SHUFFLE phase implementation
     */
    private function shuffleByCategory(array $mappedData): array
    {
        $shuffled = [];

        foreach ($mappedData as $item) {
            $key = $item['key'];

            if (!isset($shuffled[$key])) {
                $shuffled[$key] = [];
            }

            $shuffled[$key][] = $item['value'];
        }

        return $shuffled;
    }

    /**
     * REDUCE phase implementation
     */
    private function reduceSalesData(array $shuffledData): array
    {
        $reduced = [];

        foreach ($shuffledData as $categoryId => $values) {
            $totalRevenue = 0;
            $totalQuantity = 0;
            $totalCount = 0;

            foreach ($values as $value) {
                $totalRevenue += $value['revenue'];
                $totalQuantity += $value['quantity'];
                $totalCount += $value['count'];
            }

            $reduced[$categoryId] = [
                'total_revenue' => $totalRevenue,
                'total_quantity' => $totalQuantity,
                'total_transactions' => $totalCount,
                'average_transaction_value' => $totalRevenue / $totalCount
            ];
        }

        return $reduced;
    }

    /**
     * SLIDING WINDOW algorithm untuk real-time analytics
     */
    public function slidingWindowAnalysis(array $timeSeriesData, int $windowSize): array
    {
        $results = [];
        $dataCount = count($timeSeriesData);

        for ($i = 0; $i <= $dataCount - $windowSize; $i++) {
            $window = array_slice($timeSeriesData, $i, $windowSize);

            $windowAnalysis = [
                'start_index' => $i,
                'end_index' => $i + $windowSize - 1,
                'sum' => array_sum($window),
                'average' => array_sum($window) / $windowSize,
                'min' => min($window),
                'max' => max($window),
                'trend' => $this->calculateTrend($window)
            ];

            $results[] = $windowAnalysis;
        }

        return $results;
    }

    /**
     * CALCULATE trend dalam window
     */
    private function calculateTrend(array $window): string
    {
        $windowSize = count($window);
        $firstHalf = array_slice($window, 0, floor($windowSize / 2));
        $secondHalf = array_slice($window, ceil($windowSize / 2));

        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);

        $difference = $secondAvg - $firstAvg;
        $threshold = array_sum($window) / $windowSize * 0.05; // 5% threshold

        if (abs($difference) < $threshold) {
            return 'stable';
        } elseif ($difference > 0) {
            return 'increasing';
        } else {
            return 'decreasing';
        }
    }

    /**
     * BLOOM FILTER untuk membership testing
     * Probabilistic data structure
     */
    public function createBloomFilter(array $elements, int $filterSize = 1000): array
    {
        $bitArray = array_fill(0, $filterSize, 0);
        $hashFunctions = 3;

        // ADD elements to bloom filter
        foreach ($elements as $element) {
            for ($i = 0; $i < $hashFunctions; $i++) {
                $hash = $this->hash($element, $i) % $filterSize;
                $bitArray[$hash] = 1;
            }
        }

        return $bitArray;
    }

    /**
     * CHECK membership dalam bloom filter
     */
    public function checkBloomFilter(array $bitArray, string $element): bool
    {
        $filterSize = count($bitArray);
        $hashFunctions = 3;

        for ($i = 0; $i < $hashFunctions; $i++) {
            $hash = $this->hash($element, $i) % $filterSize;

            if ($bitArray[$hash] == 0) {
                return false; // Definitely not in set
            }
        }

        return true; // Possibly in set
    }

    /**
     * HASH function untuk bloom filter
     */
    private function hash(string $element, int $seed): int
    {
        return crc32($element . $seed) & 0x7FFFFFFF; // Ensure positive
    }
}
```

## 🛠️ **Latihan Praktis**

### **1. Algorithm Implementation Challenge**

Implementasikan algoritma advanced:

```php
// A* pathfinding algorithm untuk delivery optimization
// Red-Black Tree untuk balanced data structure
// Suffix Array untuk advanced text processing
// Monte Carlo simulation untuk risk analysis
```

### **2. Performance Analysis**

Analisis kompleksitas algorithm:

```php
// Time complexity measurement
// Space complexity optimization
// Big O notation analysis
// Algorithm comparison benchmarking
```

### **3. Real-world Algorithm Application**

Terapkan algoritma untuk business problems:

```php
// Inventory reorder point calculation
// Dynamic pricing algorithm
// Customer segmentation using clustering
// Fraud detection pattern matching
```

---

**💡 Kesimpulan:** Implementasi programming algorithms di ApotekPro mendemonstrasikan penggunaan algoritma yang tepat untuk memecahkan masalah bisnis, mulai dari sorting dan searching hingga optimization dan statistical analysis, dengan fokus pada efficiency dan scalability.

**🎯 Poin Pembelajaran Utama:**

-   **Sorting Algorithms** untuk organizing data efficiently (merge sort, quick sort, heap sort)
-   **Searching Algorithms** untuk fast data retrieval (binary search, KMP, fuzzy search)
-   **Mathematical Algorithms** untuk business analytics dan forecasting
-   **Optimization Algorithms** untuk resource allocation dan performance improvement
-   **Data Processing Algorithms** untuk handling large datasets dengan map-reduce patterns
