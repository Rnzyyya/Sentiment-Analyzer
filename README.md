# Sentiment Analyzer

A modern, PHP-based sentiment analysis application powered by machine learning with a beautiful, responsive web interface.

## 🔗 Links

- **YouTube Video**: [Watch Demo](https://youtu.be/UIfEC8s6QA8)
- **Deployed Link**: [SentimentAnalyzer.infinityfree.me](https://SentimentAnalyzer.infinityfree.me)
- **Canva Design**: [View Design](https://www.canva.com/design/DAG7K8KrClY/6LC38SfPG_xTqyn0KjSn1g/edit?utm_content=DAG7K8KrClY&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton)

## ✨ Features

### Machine Learning
- **Advanced ML Algorithms**: Uses Naive Bayes classifier with TF-IDF vectorization
- **N-gram Tokenization**: Unigrams and bigrams for better feature extraction
- **Enhanced Preprocessing**: Stop word removal, URL/email filtering, text normalization
- **Confidence Scoring**: Provides confidence levels for each prediction
- **Comprehensive Evaluation**: Precision, recall, F1-score, and confusion matrix metrics
- **Intelligent Fallback**: Enhanced keyword-based classification when ML models aren't available

### Web Interface
- **Modern, Responsive Design**: Beautiful gradient-based UI with smooth animations
- **Real-time Feedback**: Character/word counter, loading states, and visual feedback
- **Sentiment Visualization**: Color-coded badges, confidence meters, and method indicators
- **Mobile-Friendly**: Fully responsive design that works on all devices
- **Smooth Animations**: Professional transitions and hover effects

### Admin Dashboard
- **Real-time Statistics**: Track total analyses, sentiment distribution, and percentages
- **Model Management**: View model status, retrain models, and evaluate performance
- **Analysis History**: View recent analyses with sentiment, confidence, and method
- **Performance Metrics**: Detailed model evaluation with accuracy and per-class metrics

### Data Persistence
- **SQLite Database**: Stores all analysis history for tracking and analytics
- **Efficient Storage**: Optimized database schema with indexes for fast queries
- **Statistics Tracking**: Automatic calculation of sentiment distribution

##  Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd sentiment_analyzer
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure web server**
   - Point your web server document root to the `/public` directory
   - Ensure PHP >= 7.4 is installed
   - Enable SQLite extension (usually enabled by default)

4. **Set permissions**
   ```bash
   chmod -R 755 data/
   chmod -R 755 models/
   ```

5. **Train the model (optional)**
   - Access the admin dashboard at `/admin.php`
   - Click "Retrain Model" to train with your dataset
   - Or use the existing pre-trained models in `/models/`

## 📁 Project Structure

```
sentiment_analyzer/
│── composer.json          # Composer configuration
│── README.md              # Project documentation
│── .gitignore            # Git ignore rules
│── /public               # Public-facing files
│
│    ├── submit.php       # Form submission handler
│    ├── admin.php        # Admin dashboard
│    └── assets/          # Static assets
│         ├── css/        # Stylesheets
│         └── js/         # JavaScript files
│── /src                  # Source code
│    ├── MLProcessor.php  # ML processing class
│    └── Database.php     # Database handler
│── /dataset              # Training and test data
│    ├── training.csv     # Training dataset
│    └── test.csv         # Test dataset
│── /models               # Serialized ML models
│    ├── classifier.ser   # Trained classifier
│    ├── vectorizer.ser   # Feature vectorizer
│    └── tfidf.ser        # TF-IDF transformer
│── /data                 # Application data
│    └── analyses.db      # SQLite database (auto-created)
│── /views                # View templates
│    ├── header.php       # Header template
│    └── footer.php       # Footer template
│─── /docs                 # Documentation
│    └── presentation.txt # Presentation materials
│── index.php        # User interface
```

## 🎯 Usage

### User Interface
1. Navigate to `index.php` in your browser
2. Enter text in the text area
3. Click "Analyze Sentiment"
4. View results with confidence score and method used

### Admin Dashboard
1. Navigate to `admin.php`
2. View system statistics and analysis history
3. Monitor model performance metrics
4. Retrain models using the training dataset

### API Usage (Programmatic)
```php
require_once 'vendor/autoload.php';
require_once 'src/MLProcessor.php';

use App\MLProcessor;

$processor = new MLProcessor();
$result = $processor->analyzeSentiment("I love this product!", true);

echo "Sentiment: " . $result['sentiment'] . "\n";
echo "Confidence: " . ($result['confidence'] * 100) . "%\n";
echo "Method: " . $result['method'] . "\n";
```

## 🔧 Configuration

### Model Training
The system uses CSV files with the format:
```csv
text,sentiment
"I love this product!",positive
"This is terrible",negative
"It's okay",neutral
```

### Database
The SQLite database is automatically created in `/data/analyses.db` on first use. No manual setup required.

## ⚠️ Important Instructions

- **Default DB is SQLite**: Works out-of-the-box. Data file: `data/analyses.db`.
- **Switch to MySQL (optional)**:
  - Create a DB named `sentiment_analyzer` in phpMyAdmin.
  - In `public/submit.php` and `public/admin.php`, uncomment `DatabaseMySQL` lines and comment the SQLite ones.
  - Update credentials in `src/DatabaseMySQL.php` if needed.
- **Retraining the model**:
  - Go to `admin.php` and click “Retrain Model”.
  - Ensure `vendor/` exists (run `composer install`), the dataset files are readable, and `models/` is writable.
- **Permissions**:
  - `data/` and `models/` must be writable by the web server.
- **Environment**:
  - PHP ≥ 7.4 with SQLite (default) or MySQL PDO extension if you switch.
  - php-ai/php-ml installed via `composer install`.
- **Security**:
  - Admin has no auth; add authentication before production.
  - Sanitize/validate inputs (already in place) and consider rate limiting.

## 📊 Model Evaluation

The system provides comprehensive evaluation metrics:
- **Accuracy**: Overall prediction accuracy
- **Precision**: Per-class precision scores
- **Recall**: Per-class recall scores
- **F1-Score**: Harmonic mean of precision and recall
- **Confusion Matrix**: Detailed prediction breakdown

## 🎨 Customization

### Styling
Modify `/public/assets/css/style.css` to customize the appearance. The design uses CSS variables for easy theming.

### Keywords
Enhance the keyword-based fallback by modifying the sentiment lexicons in `MLProcessor.php`.

## 📝 Requirements

- PHP >= 7.4
- Composer
- SQLite extension (usually enabled by default)
- Web server (Apache/Nginx)
- php-ai/php-ml library (installed via Composer)

## 🔒 Security Notes

- The admin dashboard currently has no authentication. Add authentication before production use.
- Sanitize user input (already implemented in the code)
- Consider rate limiting for production deployments

## 🚧 Future Enhancements

- [ ] User authentication system
- [ ] API key authentication for programmatic access
- [ ] Batch processing endpoint
- [ ] Export analysis history
- [ ] Advanced visualization charts
- [ ] Multi-language support
- [ ] Sentiment intensity scoring
- [ ] Custom model training interface

## 📄 License

All rights reserved.

## 👤 Authors

| Name                  | Contributions    |
|-----------------------|------------------|
| Diamante, Karll Waitan | UI/UX           |
| Fule, Tatz           | ML Development  |
| Ramos, Renz Rayson   | Backend         |

---
