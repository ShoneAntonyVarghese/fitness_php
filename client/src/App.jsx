import React, { useEffect, useState } from 'react';
import axios from 'axios';

function App() {
  const [message, setMessage] = useState('');

  useEffect(() => {
    // The URL points to your backend server's test route
    axios.get('/api/test')
      .then(response => {
        setMessage(response.data.message);
      })
      .catch(error => {
        console.error("There was an error connecting to the server:", error);
      });
  }, []);

  return (
    <div className="App">
      <h1>React Frontend</h1>
      <p>Message from Backend: <strong>{message}</strong></p>
    </div>
  );
}

export default App;