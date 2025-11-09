// Global variables
let trips = [];             
let filteredTrips = [];     
let currentPage = 0;         
const tripsPerPage = 2;      

fetch('trips.json')
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        trips = data;
        console.log("Trips loaded:", trips);
    })
    .catch(error => {
        console.error("Failed to load JSON:", error);
        alert("Failed to load trip data. Make sure Apache is running and you opened via localhost.");
    });


document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("tripForm");

    form.addEventListener("submit", e => {
        e.preventDefault();

        const budget = parseInt(document.getElementById("budget").value);
        const days = parseInt(document.getElementById("days").value);

        if (isNaN(budget) || isNaN(days)) {
            alert("Please enter valid numbers.");
            return;
        }

        filteredTrips = trips.filter(trip =>
            trip.budget <= budget * 1.2 &&
            trip.daysRequired >= (days - 1) &&
            trip.daysRequired <= (days + 1)
        );


        filteredTrips.sort((a, b) => {
            const budgetDiffA = Math.abs(a.budget - budget);
            const budgetDiffB = Math.abs(b.budget - budget);
            const dayDiffA = Math.abs(a.daysRequired - days);
            const dayDiffB = Math.abs(b.daysRequired - days);


            return (budgetDiffA + dayDiffA * 1000) - (budgetDiffB + dayDiffB * 1000);
        });

        currentPage = 0;

        if (filteredTrips.length === 0) {
            document.getElementById("recommendations").innerHTML = "<p>No trips match your criteria.</p>";
        } else {
            displayTrips();
        }
    });

    document.getElementById("prevBtn").addEventListener("click", () => {
        if (currentPage > 0) {
            currentPage--;
            displayTrips();
        }
    });

    document.getElementById("nextBtn").addEventListener("click", () => {
        if ((currentPage + 1) * tripsPerPage < filteredTrips.length) {
            currentPage++;
            displayTrips();
        }
    });
});
function displayTrips() {
    const container = document.getElementById("recommendations");
    container.innerHTML = "";

    const start = currentPage * tripsPerPage;
    const end = start + tripsPerPage;
    const pageTrips = filteredTrips.slice(start, end);

    pageTrips.forEach(trip => {
        const card = document.createElement("div");
        card.className = "recommendation-card";

        card.innerHTML = `
            ${trip.image ? `<img src="${trip.image}" alt="${trip.destination}" style="width:200px; height:auto;">` : ''}
            <p><strong>${trip.destination}</strong></p>
            <p>Type: ${trip.type}</p>
            <p>Days: ${trip.daysRequired}</p>
            <p>Budget: ₹${trip.budget}</p>
            <p>${trip.description}</p>
        `;
        container.appendChild(card);
    });
}
