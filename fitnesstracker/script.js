document.addEventListener('DOMContentLoaded', () => {
    const workoutForm = document.getElementById('workout-form');
    const workoutList = document.getElementById('workout-list');
    const goalForm = document.getElementById('goal-form');
    const currentGoal = document.getElementById('current-goal');

    // Fetch and display existing data on page load
    loadWorkouts();
    loadGoal();

    // Event listener for submitting a new workout
    workoutForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Prevent default form submission

        const workout = {
            date: document.getElementById('workout-date').value,
            type: document.getElementById('workout-type').value,
            duration: document.getElementById('workout-duration').value
        };

        // Send data to the PHP script
        try {
            const response = await fetch('api/save_workout.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(workout)
            });
            const result = await response.json();
            if (result.status === 'success') {
                loadWorkouts(); // Reload the list
                workoutForm.reset(); // Clear the form
            } else {
                alert('Error logging workout: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        }
    });

    // Event listener for setting a new goal
    goalForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const goal = { text: document.getElementById('goal-text').value };

        try {
            const response = await fetch('api/save_goal.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(goal)
            });
            const result = await response.json();
            if (result.status === 'success') {
                loadGoal(); // Reload the goal display
            }
        } catch (error) {
            console.error('Error:', error);
        }
    });

    // Function to load and display workouts
    async function loadWorkouts() {
        try {
            const response = await fetch('api/get_workouts.php');
            const workouts = await response.json();

            workoutList.innerHTML = ''; // Clear current list

            if (workouts.length === 0) {
                workoutList.innerHTML = '<p>No workouts logged yet.</p>';
            } else {
                // Display workouts in reverse chronological order
                workouts.sort((a, b) => new Date(b.date) - new Date(a.date));
                workouts.forEach(workout => {
                    const item = document.createElement('div');
                    item.className = 'workout-item';
                    item.innerHTML = `
                        <p><strong>Date:</strong> ${workout.date}</p>
                        <p><strong>Type:</strong> ${workout.type}</p>
                        <p><strong>Duration:</strong> ${workout.duration} minutes</p>
                    `;
                    workoutList.appendChild(item);
                });
            }
        } catch (error) {
            console.error('Error fetching workouts:', error);
        }
    }

    // Function to load and display the current goal
    async function loadGoal() {
        try {
            const response = await fetch('api/get_goal.php');
            const goal = await response.json();
            if (goal && goal.text) {
                currentGoal.textContent = goal.text;
                document.getElementById('goal-text').value = goal.text; // Also set it in the textarea
            } else {
                 currentGoal.textContent = "No goal set yet.";
            }
        } catch (error) {
            console.error('Error fetching goal:', error);
        }
    }
});