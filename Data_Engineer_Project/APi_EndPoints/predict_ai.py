import os
import sys
import joblib

# تحديد مسار الموديل نسبة لمكان هذا الملف حتى يعمل من أي مكان
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "Mymodel.joblib")

loaded_model = joblib.load(MODEL_PATH)

# نفس قاموس الترميز الخاص بك تماماً
A = {
    'Outlook': ['Overcast', 'Rainy', 'Sunny'],
    'Temp': ['Cool', 'Hot', 'Mild'],
    'Humidity': ['High', 'Normal'],
    'Windy': ['False', 'True'],
    'Play': ['No', 'Yes']
}

def encode_input(input_data):
    return [
        A['Outlook'].index(input_data['Outlook']),
        A['Temp'].index(input_data['Temp']),
        A['Humidity'].index(input_data['Humidity']),
        A['Windy'].index(input_data['Windy'])
    ]

def main():
    # نتوقع 4 وسيطات من سطر الأوامر: Outlook Temp Humidity Windy
    if len(sys.argv) < 5:
        print("Not Play")
        return

    input_data = {
        'Outlook': sys.argv[1],
        'Temp': sys.argv[2],
        'Humidity': sys.argv[3],
        'Windy': sys.argv[4]
    }

    encoded_input = encode_input(input_data)
    prediction = loaded_model.predict([encoded_input])
    raw_result = A['Play'][int(prediction[0])]

    # تحويل Yes / No إلى Play / Not Play حسب منطق المشروع
    final_label = "Play" if raw_result == "Yes" else "Not Play"
    print(final_label)

if __name__ == "__main__":
    main()