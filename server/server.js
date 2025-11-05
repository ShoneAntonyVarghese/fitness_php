// // The final, correct code for server.js

// // 1. Import necessary packages
// require('dotenv').config();
// const express = require('express');
// const cors = require('cors');

// // 2. Import the database connection
// // This line is very important! It runs the db.js file when the server starts.
// const db = require('./db');

// // 3. Initialize the Express app
// const app = express();
// const PORT = process.env.PORT || 5000; // Your .env file will set this to 2102

// // 4. Set up Middleware
// app.use(cors()); // Allows your frontend to talk to this backend
// app.use(express.json()); // Allows the server to understand JSON data from requests

// // 5. Define API Routes
// // A simple test route to confirm everything is working
// app.get('/api/test', (req, res) => {
//     res.json({ message: "Hello from the backend server!" });
// });

// /*
// // --- Future routes for features like user login will go here ---
// const authRoutes = require('./routes/auth');
// app.use('/api/auth', authRoutes);
// */

// // 6. Start the server
// app.listen(PORT, () => {
//     console.log(`Server is running on http://localhost:${PORT}`);
// });




// --- ISOLATION TEST SERVER ---
// The database connection has been temporarily disabled for this test.

require('dotenv').config();
const express = require('express');
const cors = require('cors');

// const db = require('./db'); // <-- DATABASE CONNECTION IS DISABLED

const app = express();
const PORT = process.env.PORT || 5000; // Your .env will set this to 2102

app.use(cors());
app.use(express.json());

app.get('/api/test', (req, res) => {
    // This message will appear in the backend terminal if the request is successful
    console.log("--- /api/test route was called successfully! ---");
    
    res.json({ message: "Hello from the TEST server (no database)!" });
});

app.listen(PORT, () => {
    console.log(`Test server (no database) is running on http://localhost:${PORT}`);
});