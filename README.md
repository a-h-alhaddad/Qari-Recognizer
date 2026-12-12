# 🎙️ Qari Recognizer

**An AI-powered web application that identifies Quran reciters through voice recognition.**

Qari Recognizer is a web application built with Laravel and Python that uses Deep Learning and audio feature extraction to identify Quran reciters based on their voice recordings.

Users can record audio directly through their browser or upload audio and video files. The application processes the audio and predicts which of the five supported Quran reciters it most closely matches.

## ✨ Features

- **Voice Recording:** Record audio directly through the browser.
- **Audio Upload:** Upload audio files for analysis.
- **Video Upload:** Extract audio from supported video files.
- **Audio Preprocessing:** Convert audio files into a standardized WAV format.
- **AI Voice Classification:** Predict the reciter using a trained Deep Learning model.
- **Web Integration:** Display prediction results through a Laravel interface.

## 🧠 AI & Machine Learning

The AI component is developed using Python and TensorFlow.

The prediction pipeline consists of:

1. **Audio Preprocessing:** FFmpeg converts uploaded files into WAV format with a mono channel and a 16 kHz sample rate.
2. **Feature Extraction:** Librosa extracts Mel-Frequency Cepstral Coefficients (MFCCs) from the audio.
3. **Model Prediction:** A trained TensorFlow neural network analyzes the extracted features.
4. **Classification:** The model predicts one of five supported reciter classes.

### Supported Reciters

- Yasser Al-Dosari
- Maher Al-Muaiqly
- Bandar Baleelah
- Fares Abbad
- Mishary Alafasy

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| Laravel & PHP | Web application and backend |
| Python | AI processing and prediction |
| TensorFlow | Deep Learning model |
| Librosa | Audio processing and MFCC extraction |
| NumPy | Numerical operations |
| FFmpeg | Audio conversion and preprocessing |
| HTML, CSS, JavaScript | Frontend interface |
| Bootstrap | Responsive UI |

## 🏗️ System Architecture

```text
User
  |
  v
Laravel Web Application
  |
  v
Audio Upload / Recording
  |
  v
FFmpeg
(Audio Conversion)
  |
  v
Python Prediction Script
  |
  v
Librosa
(MFCC Feature Extraction)
  |
  v
TensorFlow Model
  |
  v
Predicted Reciter
  |
  v
Laravel Displays Result
```

## 📁 Project Structure

```text
qari-recognizer/
│
├── app/
│   └── Http/
│       └── Controllers/
│
├── public/
│   └── uploads/
│
├── resources/
│   └── views/
│
├── routes/
│
├── qari_ai/
│   ├── predict_qari.py
│   ├── model.h5
│   └── label_encoder_classes.npy
│
├── README.md
└── ...
```

## ⚙️ Requirements

Before running the project, make sure you have installed:

- PHP
- Composer
- Laravel dependencies
- Python 3.10
- TensorFlow
- Librosa
- NumPy
- FFmpeg

## 🚀 Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/a-h-alhaddad/Qari-Recognizer.git
cd Qari-Recognizer
```

### 2. Install Laravel dependencies

```bash
composer install
```

### 3. Configure environment

```bash
copy .env.example .env
php artisan key:generate
```

Configure your database settings in the `.env` file if required.

### 4. Install Python dependencies

```bash
pip install tensorflow==2.13.0 librosa numpy
```

### 5. Configure Python and FFmpeg paths

Update the Python interpreter and FFmpeg executable paths in the Laravel controller to match your local environment.

### 6. Run the application

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

## 🔬 Model Evaluation

The model is trained to classify audio into five predefined reciter categories.

For reliable performance evaluation, testing should use independent recordings that were not included in the training dataset.

Useful evaluation metrics include:

- Accuracy
- Precision
- Recall
- F1-score
- Confusion Matrix

## 🎯 Project Goals

This project demonstrates practical experience in:

- Audio signal processing.
- Feature extraction using MFCC.
- Deep Learning and audio classification.
- Training and integrating machine learning models.
- Connecting Python AI scripts with Laravel applications.
- Building end-to-end AI-powered web applications.

---

## 📸 Screenshots

### Application Interface

![Qari Recognizer Home](Home.jpeg)

### Voice Recording

![Voice Recording](Result.jpeg)



---

**Qari Recognizer** — Bridging Artificial Intelligence and Quranic Audio Recognition.
