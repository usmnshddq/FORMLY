import { initializeApp } from "firebase/app";
import { getAuth } from "firebase/auth";

const firebaseConfig = {
    apiKey: "AIzaSyD-YtoS0uX3Maxtj5vZrABmMHehZW2_zJg",
    authDomain: "formly-c633b.firebaseapp.com",
    projectId: "formly-c633b",
    storageBucket: "formly-c633b.firebasestorage.app",
    messagingSenderId: "440610148320",
    appId: "1:440610148320:web:01fdb52318b9f1a359e585"
};

const app = initializeApp(firebaseConfig);

export const auth = getAuth(app);
