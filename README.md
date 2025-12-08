# Sentiment Analyzer

A PHP-based sentiment analysis application that uses machine learning to analyze text sentiment.

## Project Structure

```
/project-root
│── composer.json          # Composer configuration
│── README.md             # Project documentation
│── /public               # Public-facing files
│    ├── index.php       # User UI
│    ├── submit.php      # Handles form POST
│    ├── admin.php       # Admin dashboard
│    └── assets/         # Static assets
│         ├── css/       # Stylesheets
│         └── js/        # JavaScript files
│── /src                 # Source code
│    └── MLProcessor.php # ML processing class
│── /dataset             # Training and test data
│    ├── training.csv    # Training dataset
│    └── test.csv        # Test dataset
│── /models              # Serialized ML models
│    ├── classifier.ser  # Trained classifier
│    ├── vectorizer.ser  # Feature vectorizer
│    └── tfidf.ser       # TF-IDF transformer
│── /views               # View templates
│    ├── header.php      # Header template
│    └── footer.php      # Footer template
└── /docs                # Documentation
     └── presentation    # Presentation materials
```

## Installation

1. Clone the repository
2. Run `composer install`
3. Configure your web server to point to the `/public` directory
4. Access the application through your browser

## Usage

- **User Interface**: Access `index.php` to submit text for sentiment analysis
- **Admin Dashboard**: Access `admin.php` to view analytics and manage the system

## Requirements

- PHP >= 7.4
- Composer
- Web server (Apache/Nginx)

## License

All rights reserved.
