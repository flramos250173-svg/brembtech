<?php

return [
    'project_id' => env('FIREBASE_PROJECT_ID', 'app-73-3070b'),
    'credentials' => env('FIREBASE_CREDENTIALS', env('GOOGLE_APPLICATION_CREDENTIALS', '/etc/secrets/firebase-service.json')),
    'sync_enabled' => env('FIRESTORE_SYNC_ENABLED', env('APP_ENV', 'local') === 'production'),
    'web' => [
        'apiKey' => env('FIREBASE_API_KEY', 'AIzaSyAU89KAOsXoYf5XxBn59vf7ZiuLhMM8B2U'),
        'authDomain' => env('FIREBASE_AUTH_DOMAIN', 'app-73-3070b.firebaseapp.com'),
        'projectId' => env('FIREBASE_PROJECT_ID', 'app-73-3070b'),
        'storageBucket' => env('FIREBASE_STORAGE_BUCKET', 'app-73-3070b.firebasestorage.app'),
        'messagingSenderId' => env('FIREBASE_MESSAGING_SENDER_ID', '975341005076'),
        'appId' => env('FIREBASE_APP_ID', '1:975341005076:web:57b499862e440d41af3a01'),
        'measurementId' => env('FIREBASE_MEASUREMENT_ID', 'G-R9REV5VGL8'),
    ],
];
