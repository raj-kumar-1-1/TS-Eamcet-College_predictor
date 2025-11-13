document.addEventListener('DOMContentLoaded', (event) => {
    calculateDistances();
});


async function calculateDistances() {
    const userLocation = document.getElementById('location').value; 
    const apiKey = '5b3ce3597851110001cf624847a9b46061ff4ffcaee2250811da73b1'; 

    const userCoordinatesResponse = await fetch(`https://api.openrouteservice.org/geocode/search?api_key=${apiKey}&text=${userLocation}`);
    const userCoordinatesData = await userCoordinatesResponse.json();
    const userCoordinates = userCoordinatesData.features[0].geometry.coordinates;

    const colleges = document.querySelectorAll('.college-result');
    colleges.forEach(async (college) => {
        const collegeLocation = college.querySelector('.college-details p:nth-child(2)').innerText.split(': ')[1]; // Get college location

        const collegeCoordinatesResponse = await fetch(`https://api.openrouteservice.org/geocode/search?api_key=${apiKey}&text=${collegeLocation}`);
        const collegeCoordinatesData = await collegeCoordinatesResponse.json();
        const collegeCoordinates = collegeCoordinatesData.features[0].geometry.coordinates;

        const distanceResponse = await fetch(`https://api.openrouteservice.org/v2/directions/driving-car?api_key=${apiKey}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                coordinates: [userCoordinates, collegeCoordinates],
            }),
        });
        
        const distanceData = await distanceResponse.json();
        const distance = distanceData.routes[0].summary.distance / 1000; 

        const distanceElementId = `distance-${collegeLocation.replace(/\s+/g, '')}`; 
        const distanceElement = document.getElementById(distanceElementId);
        if (distanceElement) {
            distanceElement.innerHTML = `Distance: ${distance.toFixed(2)} km`;
        } else {
            const newDistanceElement = document.createElement('p');
            newDistanceElement.id = distanceElementId;
            newDistanceElement.innerHTML = `Distance: ${distance.toFixed(2)} km`;
            college.querySelector('.college-details').appendChild(newDistanceElement);
        }
    });
}
