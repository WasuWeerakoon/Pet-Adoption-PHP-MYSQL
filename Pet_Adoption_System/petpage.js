document.addEventListener("DOMContentLoaded", () => {
    let petData = [];

    const createPetCard = (pet) => {
        const card = document.createElement("div");
        card.className = "card-container";

        card.innerHTML = `
            <span class="${pet.available ? "pro available" : "pro notavailable"}">
                ${pet.available ? "Available" : "Not Available"}
            </span>
            <img src="${pet.pet_image}" class="img" alt="pet">
            <h3>Pet Name: ${pet.pet_name}</h3>
            <h3>Pet Type: ${pet.category}</h3>
            <h3>Gender: ${pet.gender}</h3>
            <h3>Breed: ${pet.breed}</h3>
            <h3>Age: ${pet.pet_age}</h3>
      
            <button class="primary" data-pet-id="${pet.pet_id}" ${!pet.available ? "Not Available" : ""}>
                Adopt Now
            </button>
        `;

        card.querySelector("button").addEventListener("click", (e) => {
            const petId = e.target.getAttribute("data-pet-id");
            const selectedPet = petData.find(p => p.pet_id == petId);
            showOwnerDetails(selectedPet);
        });

        return card;
    };

    const fetchPets = () => {
        fetch('fetch_itemsAll.php')
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        petData = data.data;
                        const petCardsContainer = document.getElementById("pet-cards-container");
                        petCardsContainer.innerHTML = "";
                        petData.forEach(pet => {
                            const petCard = createPetCard(pet);
                            petCardsContainer.appendChild(petCard);
                        });
                    }
                })
                .catch(error => console.error("Error fetching pets:", error));
    };

    const showOwnerDetails = (pet) => {
        if (!pet.available) {
            document.getElementById("ownerDetails").innerHTML = `
                <img src="${pet.owner_profile}" alt="${pet.owner_name}" style="width: 100px; height: 100px;border: 1px solid white; border-radius: 50%; box-shadow: 0px 10px 20px -10px rgb(0, 0, 0, 0.75);"/> 
                <p>This pet is not available.<br>If you want, please contact the owner</p>
                <p>Name: ${pet.owner_name}</p>
                <p>Email: ${pet.email}</p>
                <p>Phone: ${pet.phone}</p>
                <p>Address: ${pet.location}</p>
            `;
        } else {
            document.getElementById("ownerDetails").innerHTML = `
                
   <img src="${pet.owner_profile}" alt="${pet.owner_name}" style="width: 100px; height: 100px; border: 1px solid white; border-radius: 50%; box-shadow: 0px 10px 20px -10px rgb(0, 0, 0, 0.75);"/>    
                 <p>Name: ${pet.owner_name}</p>
                <p>Email: ${pet.email}</p>
                <p>Phone: ${pet.phone}</p>
                <p>Address: ${pet.location}</p>
            `;
        }
        $('#ownerModal').modal('show');
    };

    fetchPets();

    document.getElementById("apply-filters").addEventListener("click", () => {
        const type = document.getElementById("type").value.toLowerCase();
        const gender = document.getElementById("gender").value.toLowerCase();
        const location = document.getElementById("location").value.toLowerCase();

        const filteredPets = petData.filter(
                pet =>
            (!type || pet.category.toLowerCase().includes(type)) &&
                    (!gender || pet.gender.toLowerCase().includes(gender)) &&
                    (!location || pet.location.toLowerCase().includes(location))
        );
           
        const petCardsContainer = document.getElementById("pet-cards-container");
        petCardsContainer.innerHTML = "";
        filteredPets.forEach(pet => {
            const petCard = createPetCard(pet);
            petCardsContainer.appendChild(petCard);
        });
        
        });
    
});
