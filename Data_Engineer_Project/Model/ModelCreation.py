import pandas as pd
from sklearn.naive_bayes import CategoricalNB

data_set=pd.DataFrame({
'Outlook': ['Rainy', 'Rainy', 'Overcast', 'Sunny', 'Sunny', 'Sunny', 'Overcast',
'Rainy', 'Rainy', 'Sunny', 'Rainy', 'Overcast', 'Overcast', 'Sunny'],
'Temp': ['Hot', 'Hot', 'Hot', 'Mild', 'Cool', 'Cool', 'Cool', 'Mild', 'Cool', 'Mild',
'Mild', 'Mild', 'Hot', 'Mild'],
'Humidity': ['High', 'High', 'High', 'High', 'Normal', 'Normal', 'Normal', 'High',
'Normal', 'Normal', 'Normal', 'High', 'Normal', 'High'],
'Windy': ['False', 'True', 'False', 'False', 'False', 'True', 'True', 'False', 'False',
'False', 'True', 'True', 'False', 'True'],
'Play': ['No', 'No', 'Yes', 'Yes', 'Yes', 'No', 'Yes', 'No', 'Yes', 'Yes', 'Yes',
'Yes', 'Yes', 'No']
})



# --------------- Encoding -------------------------
from sklearn import preprocessing
A = {
'Outlook': '', 'Temp': '', 'Humidity': '', 'Windy':'' , 'Play':''
}
H = data_set.head(0).columns
for i in range(data_set.shape[1]):
    Pr_data = preprocessing.LabelEncoder()
    data_set[data_set.columns[i]]=Pr_data.fit_transform(data_set[data_set.columns[i]])
    A[H[i]] = list(Pr_data.classes_)


X = data_set.iloc[:,:-1].values
Y = data_set.iloc[:,-1].values
print(X)
print(Y)
model=CategoricalNB()
model.fit(X,Y)
# --------------- Save The Model --------------------
import joblib
filename = "Mymodel.joblib"
joblib.dump(model, filename)
print("A =", A)






