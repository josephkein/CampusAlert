import { initializeApp } from "@firebase/app";

const firebaseConfig = {
    // Firebase configuration
  apiKey: "AIzaSyBch92nGpItFK53VjQ7duWqJmFtQNgm57Y",
  authDomain: "campusalert-fa71c.firebaseapp.com",
  projectId: "campusalert-fa71c",
  storageBucket: "campusalert-fa71c.firebasestorage.app",
  messagingSenderId: "326735141467",
  appId: "1:326735141467:web:5bb84a2c044ea615b2fd7e",
  measurementId: "G-3BZCY176K9"

};

const app = initializeApp(firebaseConfig);

// Public key from Firebase > Cloud Messaging > Web Push certificates.
const vapidKey = 'BKZPOn3RXjXibtY6yh0w62b8DfQ8rwoF6lBc1ENKAu-VBrL7vGGO1gI-Gr8GbIvY_TvbvYJmFBXKoBtqEmZJQ2s';

// Create Messaging only after checking browser support on a responder page.
export { app, vapidKey };
