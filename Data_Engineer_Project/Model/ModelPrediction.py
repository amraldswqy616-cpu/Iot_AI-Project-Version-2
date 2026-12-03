# ------ Load The Model ------

import joblib

filename = "Mymodel.joblib"
Loaded_model = joblib.load(filename)


# ------ Encoding Dictionary ------

A = {
    'Outlook': ['Overcast', 'Rainy', 'Sunny'],
    'Temp': ['Cool', 'Hot', 'Mild'],
    'Humidity': ['High', 'Normal'],
    'Windy': ['False', 'True'],
    'Play': ['No', 'Yes']
}


# ------ Encoding Function ------

def encode_input(input_data):

    encoded_data = []

    encoded_data.append(A['Outlook'].index(input_data['Outlook']))
    encoded_data.append(A['Temp'].index(input_data['Temp']))
    encoded_data.append(A['Humidity'].index(input_data['Humidity']))
    encoded_data.append(A['Windy'].index(input_data['Windy']))

    return encoded_data


# ------ New Input Data ------

input_data = {
    'Outlook': 'Rainy',
    'Temp': 'Cool',
    'Humidity': 'Normal',
    'Windy': 'False'
}


# ------ Encoding New Data ------

encoded_input = encode_input(input_data)

print("Encoded Input:", encoded_input)


# ------ AI Prediction ------

prediction = Loaded_model.predict([encoded_input])

print("Prediction Number:", prediction[0])


# ------ Decode Prediction ------

result = A['Play'][prediction[0]]

print("AI Prediction:", result)


# ------ LED Decision ------

if result == "Yes":
    print("Play")
    print("GREEN LED + BLUE LED")

else:
    print("Not Play")
    print("RED LED + BLUE LED")



