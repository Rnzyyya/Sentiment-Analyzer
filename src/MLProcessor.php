<?php

namespace App;

/**
 * MLProcessor - Enhanced Machine Learning Processor for Sentiment Analysis
 * Uses advanced ML algorithms with confidence scoring and improved preprocessing
 */
class MLProcessor
{
    private $modelsPath;
    private $classifier;
    private $vectorizer;
    private $tfidf;
    private $useML;
    private $stopWords;

    public function __construct()
    {
        $this->modelsPath = __DIR__ . '/../models/';
        $this->useML = defined('HAVE_PHPML') && HAVE_PHPML && class_exists('Phpml\\Classification\\NaiveBayes');
        $this->initializeStopWords();
    }

    /**
     * Initialize common stop words for better preprocessing
     */
    private function initializeStopWords()
    {
        $this->stopWords = [
            'a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from',
            'has', 'he', 'in', 'is', 'it', 'its', 'of', 'on', 'that', 'the',
            'to', 'was', 'will', 'with', 'the', 'this', 'but', 'they', 'have',
            'had', 'what', 'said', 'each', 'which', 'their', 'time', 'if',
            'up', 'out', 'many', 'then', 'them', 'these', 'so', 'some', 'her',
            'would', 'make', 'like', 'into', 'him', 'has', 'two', 'more',
            'very', 'after', 'words', 'long', 'than', 'first', 'been', 'call',
            'who', 'oil', 'sit', 'now', 'find', 'down', 'day', 'did', 'get',
            'come', 'made', 'may', 'part'
        ];
    }

    /**
     * Load serialized ML models
     */
    private function loadModels()
    {
        $classifierPath = $this->modelsPath . 'classifier.ser';
        $vectorizerPath = $this->modelsPath . 'vectorizer.ser';
        $tfidfPath = $this->modelsPath . 'tfidf.ser';

        if (!file_exists($classifierPath) || !file_exists($vectorizerPath) || !file_exists($tfidfPath)) {
            throw new \Exception("ML models not found.");
        }

        // Try to unserialize, but handle corruption gracefully
        try {
            $classifierData = file_get_contents($classifierPath);
            if ($classifierData === false) {
                throw new \Exception("Could not read classifier file");
            }
            // Suppress warnings for unserialize and handle errors properly
            $this->classifier = @unserialize($classifierData);
            // Validate it's actually a PHP-ML object
            if ($this->classifier === false || !is_object($this->classifier) || !method_exists($this->classifier, 'predict')) {
                throw new \Exception("Invalid classifier data");
            }
        } catch (\Exception $e) {
            error_log("Failed to load classifier: " . $e->getMessage());
            throw new \Exception("Classifier model corrupted or incompatible. Please retrain the model.");
        }

        try {
            $vectorizerData = file_get_contents($vectorizerPath);
            if ($vectorizerData === false) {
                throw new \Exception("Could not read vectorizer file");
            }
            $this->vectorizer = @unserialize($vectorizerData);
            if ($this->vectorizer === false || !is_object($this->vectorizer) || !method_exists($this->vectorizer, 'transform')) {
                throw new \Exception("Invalid vectorizer data");
            }
        } catch (\Exception $e) {
            error_log("Failed to load vectorizer: " . $e->getMessage());
            throw new \Exception("Vectorizer model corrupted or incompatible. Please retrain the model.");
        }

        try {
            $tfidfData = file_get_contents($tfidfPath);
            if ($tfidfData === false) {
                throw new \Exception("Could not read TF-IDF file");
            }
            $this->tfidf = @unserialize($tfidfData);
            if ($this->tfidf === false || !is_object($this->tfidf) || !method_exists($this->tfidf, 'transform')) {
                throw new \Exception("Invalid TF-IDF data");
            }
        } catch (\Exception $e) {
            error_log("Failed to load TF-IDF: " . $e->getMessage());
            throw new \Exception("TF-IDF model corrupted or incompatible. Please retrain the model.");
        }
    }

    /**
     * Analyze sentiment of given text with confidence score
     * Returns array with sentiment and confidence
     */
    public function analyzeSentiment(string $text, bool $returnConfidence = false): array|string
    {
        $processedText = $this->preprocessText($text);
        $originalText = $text;

        if ($this->useML && class_exists('Phpml\\Classification\\NaiveBayes')) {
            try {
                // Initialize ML classes if needed
                if (!$this->vectorizer) {
                    $this->vectorizer = new \Phpml\FeatureExtraction\TokenCountVectorizer(
                        new \Phpml\Tokenization\NGramWordTokenizer(1, 2) // Use unigrams and bigrams
                    );
                    $this->tfidf = new \Phpml\FeatureExtraction\TfIdfTransformer();

                    // Try to load trained models - if they fail or don't exist, use keyword fallback
                    try {
                        $this->loadModels();
                    } catch (\Exception $e) {
                        // Models corrupted or don't exist, fall back to keyword classification
                        $result = $this->enhancedKeywordClassification($processedText, $originalText);
                        return $returnConfidence ? $result : $result['sentiment'];
                    }
                }

                // Transform text to features
                $features = [$processedText];
                $this->vectorizer->transform($features);
                $this->tfidf->transform($features);

                // Predict sentiment (predict returns array for multiple samples)
                $predictions = $this->classifier->predict($features);
                $sentiment = is_array($predictions) ? $predictions[0] : $predictions;
                
                // Calculate confidence score (simplified - using keyword analysis as confidence indicator)
                $confidence = $this->calculateConfidence($processedText, $sentiment);
                
                $result = [
                    'sentiment' => ucfirst(strtolower($sentiment)),
                    'confidence' => $confidence,
                    'method' => 'ml'
                ];

                return $returnConfidence ? $result : $result['sentiment'];

            } catch (\Exception $e) {
                // Fallback to keyword-based if ML fails
                $result = $this->enhancedKeywordClassification($processedText, $originalText);
                return $returnConfidence ? $result : $result['sentiment'];
            }
        } else {
            // Use enhanced keyword-based classification
            $result = $this->enhancedKeywordClassification($processedText, $originalText);
            return $returnConfidence ? $result : $result['sentiment'];
        }
    }

    /**
     * Calculate confidence score based on keyword strength and text analysis
     */
    private function calculateConfidence(string $text, $predictedSentiment): float
    {
        $sentiment = is_array($predictedSentiment) ? $predictedSentiment[0] : $predictedSentiment;
        $analysis = $this->enhancedKeywordClassification($text, '');
        
        // If ML and keyword analysis agree, higher confidence
        if ($analysis['sentiment'] === $sentiment) {
            return min(0.95, 0.7 + ($analysis['confidence'] * 0.25));
        }
        
        // If they disagree, lower confidence
        return max(0.5, 0.6 - abs($analysis['confidence'] - 0.5));
    }

    /**
     * Enhanced text preprocessing with stop word removal and better normalization
     */
    private function preprocessText(string $text): string
    {
        // Convert to lowercase
        $text = strtolower($text);
        
        // Remove URLs
        $text = preg_replace('/https?:\/\/[^\s]+/', '', $text);
        
        // Remove email addresses
        $text = preg_replace('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', '', $text);
        
        // Remove special characters but keep spaces and basic punctuation for context
        $text = preg_replace('/[^\w\s]/u', ' ', $text);
        
        // Remove extra whitespace
        $text = preg_replace('/\s+/', ' ', trim($text));
        
        // Remove stop words
        $words = explode(' ', $text);
        $words = array_filter($words, function($word) {
            return strlen($word) > 2 && !in_array($word, $this->stopWords);
        });
        
        return implode(' ', $words);
    }

    /**
     * Clear/delete existing model files
     */
    public function clearModels(): bool
    {
        $files = ['classifier.ser', 'vectorizer.ser', 'tfidf.ser'];
        $allDeleted = true;
        
        foreach ($files as $file) {
            $filePath = $this->modelsPath . $file;
            if (file_exists($filePath)) {
                if (!@unlink($filePath)) {
                    error_log("Failed to delete model file: " . $file);
                    $allDeleted = false;
                }
            }
        }
        
        // Reset loaded models
        $this->classifier = null;
        $this->vectorizer = null;
        $this->tfidf = null;
        
        return $allDeleted;
    }

    /**
     * Train models with CSV dataset
     * CSV format: text,sentiment
     */
    public function trainModels(string $datasetPath, bool $clearOldModels = true): bool
    {
        if (!$this->useML) {
            error_log("ML training failed: PHP-ML not available. Check if HAVE_PHPML is defined and Phpml\\Classification\\NaiveBayes class exists.");
            return false;
        }

        if (!file_exists($datasetPath)) {
            error_log("ML training failed: Dataset file not found at: " . $datasetPath);
            return false;
        }
        
        if (!is_readable($datasetPath)) {
            error_log("ML training failed: Dataset file is not readable: " . $datasetPath);
            return false;
        }

        // Clear old models first to avoid conflicts
        if ($clearOldModels) {
            $this->clearModels();
        }

        $samples = [];
        $labels = [];
        if (($handle = fopen($datasetPath, 'r')) !== false) {
            // Skip header
            fgetcsv($handle, 0, ',', '"', '\\');
            while (($data = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                if (count($data) >= 2 && !empty(trim($data[0]))) {
                    $samples[] = $this->preprocessText($data[0]);
                    $labels[] = strtolower(trim($data[1]));
                }
            }
            fclose($handle);
        }

        if (empty($samples)) {
            error_log("No valid training samples found in dataset");
            return false;
        }

        // Create new vectorizer and TF-IDF transformer
        $this->vectorizer = new \Phpml\FeatureExtraction\TokenCountVectorizer(
            new \Phpml\Tokenization\NGramWordTokenizer(1, 2) // Unigrams and bigrams
        );
        $this->tfidf = new \Phpml\FeatureExtraction\TfIdfTransformer();

        // Fit and transform
        $this->vectorizer->fit($samples);
        $transformedSamples = $samples; // Copy for transformation
        $this->vectorizer->transform($transformedSamples);
        $this->tfidf->fit($transformedSamples);
        $this->tfidf->transform($transformedSamples);

        // Train classifier
        $this->classifier = new \Phpml\Classification\NaiveBayes();
        $this->classifier->train($transformedSamples, $labels);

        // Ensure models directory exists and is writable
        if (!is_dir($this->modelsPath)) {
            if (!mkdir($this->modelsPath, 0755, true)) {
                error_log("ML training failed: Could not create models directory: " . $this->modelsPath);
                return false;
            }
        }
        
        if (!is_writable($this->modelsPath)) {
            error_log("ML training failed: Models directory is not writable: " . $this->modelsPath);
            return false;
        }

        // Save models with error handling
        try {
            $classifierPath = $this->modelsPath . 'classifier.ser';
            $vectorizerPath = $this->modelsPath . 'vectorizer.ser';
            $tfidfPath = $this->modelsPath . 'tfidf.ser';
            
            $classifierSaved = @file_put_contents($classifierPath, serialize($this->classifier));
            $vectorizerSaved = @file_put_contents($vectorizerPath, serialize($this->vectorizer));
            $tfidfSaved = @file_put_contents($tfidfPath, serialize($this->tfidf));
            
            if ($classifierSaved === false) {
                error_log("Failed to save classifier to: " . $classifierPath);
                return false;
            }
            if ($vectorizerSaved === false) {
                error_log("Failed to save vectorizer to: " . $vectorizerPath);
                return false;
            }
            if ($tfidfSaved === false) {
                error_log("Failed to save TF-IDF to: " . $tfidfPath);
                return false;
            }
            
            return true;
        } catch (\Exception $e) {
            error_log("Error saving models: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Evaluate model with test CSV - returns comprehensive metrics
     */
    public function evaluateModel(string $testDataPath): array
    {
        if (!$this->useML || !$this->classifier) {
            try {
                $this->loadModels();
            } catch (\Exception $e) {
                return ['error' => 'ML not available or not trained'];
            }
        }

        if (!file_exists($testDataPath)) {
            return ['error' => 'Test data not found'];
        }

        $samples = [];
        $labels = [];
        if (($handle = fopen($testDataPath, 'r')) !== false) {
            fgetcsv($handle, 0, ',', '"', '\\');
            while (($data = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                if (count($data) >= 2 && !empty($data[0])) {
                    $samples[] = $this->preprocessText($data[0]);
                    $labels[] = strtolower(trim($data[1]));
                }
            }
            fclose($handle);
        }

        if (empty($samples)) {
            return ['error' => 'No valid test samples found'];
        }

        // Transform samples
        $this->vectorizer->transform($samples);
        $this->tfidf->transform($samples);

        $predicted = $this->classifier->predict($samples);
        
        // Normalize predictions - handle both array and string returns
        if (!is_array($predicted)) {
            $predicted = [$predicted];
        }
        $predicted = array_map(function($p) {
            return is_array($p) ? strtolower($p[0]) : strtolower($p);
        }, $predicted);

        // Calculate metrics
        $correct = 0;
        $confusionMatrix = [
            'positive' => ['positive' => 0, 'negative' => 0, 'neutral' => 0],
            'negative' => ['positive' => 0, 'negative' => 0, 'neutral' => 0],
            'neutral' => ['positive' => 0, 'negative' => 0, 'neutral' => 0]
        ];

        foreach ($labels as $i => $label) {
            $pred = $predicted[$i] ?? 'neutral';
            if ($pred === $label) {
                $correct++;
            }
            if (isset($confusionMatrix[$label][$pred])) {
                $confusionMatrix[$label][$pred]++;
            }
        }

        $accuracy = count($labels) ? $correct / count($labels) : 0;

        // Calculate precision, recall, F1 for each class
        $metrics = [];
        $classes = ['positive', 'negative', 'neutral'];
        
        foreach ($classes as $class) {
            $tp = $confusionMatrix[$class][$class] ?? 0;
            $fp = array_sum(array_column($confusionMatrix, $class)) - $tp;
            $fn = array_sum($confusionMatrix[$class]) - $tp;
            
            $precision = ($tp + $fp) > 0 ? $tp / ($tp + $fp) : 0;
            $recall = ($tp + $fn) > 0 ? $tp / ($tp + $fn) : 0;
            $f1 = ($precision + $recall) > 0 ? 2 * ($precision * $recall) / ($precision + $recall) : 0;
            
            $metrics[$class] = [
                'precision' => round($precision, 3),
                'recall' => round($recall, 3),
                'f1' => round($f1, 3)
            ];
        }

        return [
            'accuracy' => round($accuracy, 3),
            'total_samples' => count($labels),
            'correct_predictions' => $correct,
            'metrics' => $metrics,
            'confusion_matrix' => $confusionMatrix
        ];
    }

    /**
     * Enhanced keyword-based sentiment analysis with intensity scoring
     */
    private function enhancedKeywordClassification(string $text, string $originalText = ''): array
    {
        // Expanded sentiment lexicons with intensity weights
        $positiveKeywords = [
            'excellent' => 3, 'outstanding' => 3, 'fantastic' => 3, 'amazing' => 3, 'brilliant' => 3,
            'wonderful' => 2, 'great' => 2, 'awesome' => 2, 'perfect' => 2, 'superb' => 2,
            'good' => 1, 'nice' => 1, 'fine' => 1, 'decent' => 1, 'satisfactory' => 1,
            'love' => 2, 'adore' => 2, 'enjoy' => 1, 'like' => 1, 'appreciate' => 1,
            'happy' => 2, 'pleased' => 1, 'satisfied' => 1, 'delighted' => 2, 'thrilled' => 2,
            'best' => 2, 'top' => 1, 'superior' => 2, 'exceptional' => 3, 'remarkable' => 2,
            'impressive' => 2, 'incredible' => 3, 'phenomenal' => 3, 'marvelous' => 2,
            'magaling' => 2, 'masaya' => 1, 'mahusay' => 2, 'napakagaling' => 3
        ];
        
        $negativeKeywords = [
            'terrible' => 3, 'awful' => 3, 'horrible' => 3, 'disgusting' => 3, 'atrocious' => 3,
            'worst' => 3, 'hate' => 3, 'despise' => 3, 'loathe' => 3,
            'bad' => 1, 'poor' => 1, 'mediocre' => 1, 'subpar' => 1,
            'disappointed' => 2, 'frustrated' => 2, 'angry' => 2, 'upset' => 1,
            'useless' => 2, 'worthless' => 2, 'pointless' => 2, 'meaningless' => 2,
            'stupid' => 2, 'dumb' => 1, 'idiot' => 2, 'foolish' => 1, 'ridiculous' => 2,
            'annoying' => 1, 'irritating' => 1, 'bothersome' => 1,
            'slow' => 1, 'sluggish' => 1, 'delayed' => 1,
            'crap' => 2, 'garbage' => 2, 'trash' => 2, 'suck' => 2,
            'fuck' => 3, 'shit' => 2, 'damn' => 1, 'asshole' => 3, 'bitch' => 2,
            'bastard' => 2, 'bobo' => 2, 'tanga' => 2, 'gago' => 2,
            'sobrang bagal' => 2, 'hindi maayos' => 2, 'walang kwenta' => 2
        ];

        $textWords = explode(' ', $text);
        $originalWords = !empty($originalText) ? explode(' ', strtolower($originalText)) : $textWords;

        $positiveScore = 0;
        $negativeScore = 0;

        // Check individual words
        foreach ($textWords as $word) {
            if (isset($positiveKeywords[$word])) {
                $positiveScore += $positiveKeywords[$word];
            } elseif (isset($negativeKeywords[$word])) {
                $negativeScore += $negativeKeywords[$word];
            }
        }

        // Check for negations (e.g., "not good", "not bad")
        foreach ($originalWords as $i => $word) {
            if (in_array($word, ['not', 'no', 'never', 'neither', 'nobody', 'none', 'nothing', 'nowhere'])) {
                if ($i + 1 < count($originalWords)) {
                    $nextWord = $originalWords[$i + 1];
                    if (isset($positiveKeywords[$nextWord])) {
                        $negativeScore += $positiveKeywords[$nextWord] * 0.8;
                        $positiveScore -= $positiveKeywords[$nextWord] * 0.5;
                    } elseif (isset($negativeKeywords[$nextWord])) {
                        $positiveScore += $negativeKeywords[$nextWord] * 0.8;
                        $negativeScore -= $negativeKeywords[$nextWord] * 0.5;
                    }
                }
            }
        }

        // Determine sentiment
        $sentiment = 'Neutral';
        $confidence = 0.5;
        
        if ($positiveScore > $negativeScore && $positiveScore > 0) {
            $sentiment = 'Positive';
            $totalScore = $positiveScore + $negativeScore;
            $confidence = min(0.95, 0.5 + ($positiveScore / max($totalScore, 1)) * 0.45);
        } elseif ($negativeScore > $positiveScore && $negativeScore > 0) {
            $sentiment = 'Negative';
            $totalScore = $positiveScore + $negativeScore;
            $confidence = min(0.95, 0.5 + ($negativeScore / max($totalScore, 1)) * 0.45);
        }

        return [
            'sentiment' => $sentiment,
            'confidence' => round($confidence, 2),
            'method' => 'keyword'
        ];
    }

}
