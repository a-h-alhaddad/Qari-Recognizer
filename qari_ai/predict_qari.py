import sys
import os
import numpy as np
import librosa
import pickle
from tensorflow.keras.models import load_model

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

def predict_qari(file_path):
    # تحميل النموذج
    model = load_model(os.path.join(BASE_DIR, "model.h5"))

    # تحميل label encoder
    with open(os.path.join(BASE_DIR, "label_encoder.pkl"), "rb") as f:
        encoder = pickle.load(f)

    # معالجة الملف الصوتي
    y, sr = librosa.load(file_path, sr=22050)
    mfccs = librosa.feature.mfcc(y=y, sr=sr, n_mfcc=40)
    mfccs_mean = np.mean(mfccs.T, axis=0)

    # توقع
    prediction = model.predict(np.array([mfccs_mean]))
    predicted_index = np.argmax(prediction)
    predicted_label = encoder.inverse_transform([predicted_index])[0]

    return predicted_label

# التشغيل من الطرفية
if __name__ == "__main__":
    path = sys.argv[1]
    result = predict_qari(path)
    print(result)
