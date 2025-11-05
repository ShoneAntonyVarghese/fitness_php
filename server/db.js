// This is the special diagnostic code for db.js

const { Pool } = require('pg');

const pool = new Pool({
    user: process.env.DB_USER,
    host: process.env.DB_HOST,
    database: process.env.DB_DATABASE,
    password: process.env.DB_PASSWORD,
    port: process.env.DB_PORT,
});

// This self-testing block will run as soon as the server starts
(async () => {
    try {
        console.log('Attempting to connect to the database...');
        await pool.query('SELECT NOW()'); // Test the connection with a simple query
        console.log('✅ Database connection successful!');
    } catch (err) {
        console.error('❌ FATAL: Database connection failed!');
        console.error(err.stack); // This will print the exact error
    }
})();

module.exports = {
    query: (text, params) => pool.query(text, params),
};