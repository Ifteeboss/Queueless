
/* ============================================
   QUEUELESS - SHOP DETAILS
============================================ */


/*
    This array contains extra dummy information
    for each shop.

    Later, this information will come from the
    provider registration form and database.
*/

const shopDetails = [

    {
        id: 1,
        image: "https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=900",
        description: "Get a fresh haircut and professional grooming services from our experienced barbers.",
        address: "Dhanmondi 27, Dhaka, Bangladesh",
        phone: "01712345678",
        email: "classicbarber@example.com",
        hours: "10:00 AM - 9:00 PM",

        services: [
            { name: "Haircut", description: "Professional haircut", price: "৳300" },
            { name: "Beard Trim", description: "Beard trimming and styling", price: "৳150" },
            { name: "Haircut + Beard", description: "Complete grooming package", price: "৳400" }
        ]
    },

    {
        id: 2,
        image: "https://images.unsplash.com/photo-1621605815971-fbc98d665033?w=900",
        description: "A modern barber shop offering stylish haircuts and premium grooming services.",
        address: "Uttara Sector 7, Dhaka, Bangladesh",
        phone: "01812345678",
        email: "stylezone@example.com",
        hours: "10:00 AM - 9:00 PM",

        services: [
            { name: "Haircut", description: "Modern haircut", price: "৳350" },
            { name: "Hair Wash", description: "Professional hair wash", price: "৳200" },
            { name: "Beard Styling", description: "Professional beard styling", price: "৳250" }
        ]
    },

    {
        id: 3,
        image: "https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=900",
        description: "A healthcare clinic providing general medical consultation and patient care.",
        address: "Mirpur 10, Dhaka, Bangladesh",
        phone: "01912345678",
        email: "cityclinic@example.com",
        hours: "9:00 AM - 10:00 PM",

        services: [
            { name: "General Consultation", description: "Doctor consultation", price: "৳600" },
            { name: "Follow-up", description: "Follow-up consultation", price: "৳300" }
        ]
    },

    {
        id: 4,
        image: "https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=900",
        description: "Professional dental care services to help you maintain a healthy smile.",
        address: "Banani, Dhaka, Bangladesh",
        phone: "01612345678",
        email: "smiledental@example.com",
        hours: "10:00 AM - 8:00 PM",

        services: [
            { name: "Dental Checkup", description: "Basic dental examination", price: "৳500" },
            { name: "Teeth Cleaning", description: "Professional teeth cleaning", price: "৳1200" }
        ]
    },

    {
        id: 5,
        image: "https://images.unsplash.com/photo-1560066984-138dadb4c035?w=900",
        description: "A beauty salon offering skincare and professional beauty services.",
        address: "Gulshan 2, Dhaka, Bangladesh",
        phone: "01512345678",
        email: "beautycare@example.com",
        hours: "10:00 AM - 9:00 PM",

        services: [
            { name: "Facial", description: "Professional facial treatment", price: "৳1000" },
            { name: "Skin Care", description: "Basic skincare service", price: "৳700" },
            { name: "Hair Styling", description: "Professional hair styling", price: "৳500" }
        ]
    },

    {
        id: 6,
        image: "https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=900",
        description: "Dental Plus provides dental consultation and different dental care services.",
        address: "Mohammadpur, Dhaka, Bangladesh",
        phone: "01312345678",
        email: "dentalplus@example.com",
        hours: "10:00 AM - 9:00 PM",

        services: [
            { name: "Dental Checkup", description: "Basic dental examination", price: "৳500" },
            { name: "Teeth Cleaning", description: "Dental cleaning service", price: "৳1000" },
            { name: "Dental Consultation", description: "Professional consultation", price: "৳600" }
        ]
    }

];



/* ============================================
   1. GET SHOP ID FROM THE URL
============================================ */


// Example URL: shop-details.html?shop=1

const urlParameters = new URLSearchParams(window.location.search);

// Get the value of the shop parameter.
const selectedShopId = Number(urlParameters.get("shop"));



/* ============================================
   2. FIND THE SELECTED SHOP
============================================ */


let selectedShop = null;

// Search through all the shops.

for (let i = 0; i < shops.length; i++) {

    if (shops[i].id === selectedShopId) {

        selectedShop = shops[i];

        break;
    }
}


// Find the extra information for this shop.

let selectedShopDetails = null;

for (let i = 0; i < shopDetails.length; i++) {

    if (shopDetails[i].id === selectedShopId) {

        selectedShopDetails = shopDetails[i];

        break;
    }
}



/* ============================================
   3. DISPLAY SHOP INFORMATION
============================================ */


if (selectedShop !== null && selectedShopDetails !== null) {

    // Display shop image and basic information.

    document.getElementById("shopImage").src =
        selectedShopDetails.image;

    document.getElementById("shopImage").alt =
        selectedShop.name;

    document.getElementById("shopName").textContent =
        selectedShop.name;

    document.getElementById("shopCategory").textContent =
        selectedShop.category;

    document.getElementById("shopDescription").textContent =
        selectedShopDetails.description;


    // Display rating and opening time.

    document.getElementById("shopRating").textContent =
        "Rating: " + selectedShop.rating;

    document.getElementById("shopStatus").textContent =
        "Open until " + selectedShop.closingTime;


    // Display contact information.

    document.getElementById("shopAddress").textContent =
        selectedShopDetails.address;

    document.getElementById("shopPhone").textContent =
        selectedShopDetails.phone;

    document.getElementById("shopEmail").textContent =
        selectedShopDetails.email;

    document.getElementById("shopHours").textContent =
        selectedShopDetails.hours;


    // Display the next available appointment.

    document.getElementById("nextSlot").textContent =
        "Next available slot: " + selectedShop.nextSlot;



    /* ============================================
       4. DISPLAY AVAILABLE SERVICES
    ============================================ */


    const servicesContainer =
        document.getElementById("servicesContainer");


    // Go through every service of the selected shop.

    for (let i = 0; i < selectedShopDetails.services.length; i++) {

        const currentService = selectedShopDetails.services[i];


        // Create a new card for the service.

        const serviceCard = document.createElement("div");

        serviceCard.className = "service-card";


        // Create the service name.

        const serviceName = document.createElement("h3");

        serviceName.textContent = currentService.name;


        // Create the service description.

        const serviceDescription = document.createElement("p");

        serviceDescription.textContent = currentService.description;


        // Create the service price.

        const servicePrice = document.createElement("span");

        servicePrice.className = "service-price";

        servicePrice.textContent = currentService.price;


        // Add all information to the service card.

        serviceCard.appendChild(serviceName);

        serviceCard.appendChild(serviceDescription);

        serviceCard.appendChild(servicePrice);


        // Add the service card to the HTML page.

        servicesContainer.appendChild(serviceCard);

    }



    /* ============================================
       5. BOOK NOW BUTTON
    ============================================ */


    const bookButton = document.getElementById("bookButton");

    bookButton.addEventListener("click", function() {

        alert("Booking feature will be available soon!");

    });

}



/* ============================================
   6. SHOP NOT FOUND
============================================ */


else {

    document.querySelector(".details-container").innerHTML = `

        <div style="text-align: center; padding: 80px 20px;">

            <h2>Shop Not Found</h2>

            <p>Sorry, we could not find this shop.</p>

            <br>

            <a href="shops.html">Back to Shops</a>

        </div>

    `;

}
