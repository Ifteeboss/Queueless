
/* ============================================
   QUEUELESS - SHOP INFORMATION
   ============================================ */


// This array stores all available shops.
// Each shop is an object containing its own information.

const shops = [

    {
        id: 1,
        name: "Classic Barber Shop",
        category: "Barber",
        rating: 4.8,
        closingTime: "9 PM",
        nextSlot: "8:00 PM"
    },

    {
        id: 2,
        name: "Style Zone",
        category: "Barber",
        rating: 4.6,
        closingTime: "9 PM",
        nextSlot: "7:30 PM"
    },

    {
        id: 3,
        name: "City Health Clinic",
        category: "Doctor",
        rating: 4.9,
        closingTime: "10 PM",
        nextSlot: "8:30 PM"
    },

    {
        id: 4,
        name: "Smile Dental Care",
        category: "Dentist",
        rating: 4.7,
        closingTime: "8 PM",
        nextSlot: "6:00 PM"
    },

    {
        id: 5,
        name: "Beauty Care Salon",
        category: "More",
        rating: 4.5,
        closingTime: "9 PM",
        nextSlot: "7:00 PM"
    },

    {
        id: 6,
        name: "Dental Plus",
        category: "Dentist",
        rating: 4.8,
        closingTime: "9 PM",
        nextSlot: "8:00 PM"
    }

];



/* ============================================
   CONNECT HTML ELEMENTS WITH JAVASCRIPT
   ============================================ */


// Find the HTML element where shop cards will appear.

const shopContainer = document.getElementById("shopContainer");


// Find the search input field.

const searchInput = document.getElementById("searchInput");

const searchButton = document.getElementById("searchButton");

const categoryButtons = document.querySelectorAll(".category-btn");

const resultCount = document.getElementById("resultCount");

const noResult = document.getElementById("noResult");

let selectedCategory = "All";





function displayShops(shopList) {


    shopContainer.innerHTML = "";

    resultCount.textContent = shopList.length + " shops found";

    if (shopList.length === 0) {

        noResult.style.display = "block";

        return;

    }

    noResult.style.display = "none";



    // STEP 4: Create shop cards using a FOR LOOP.


    // Start from index 0.
    // Continue until all shops have been processed.
    // Increase the index by 1 after each round.

    for (let i = 0; i < shopList.length; i++) {


        // Get the current shop information.

        const currentShop = shopList[i];



        // STEP 5: Create a new HTML div.

        const shopCard = document.createElement("div");



        // Give the new div a CSS class.

        shopCard.className = "shop-card";



        // STEP 6: Add shop information inside the card.

        shopCard.innerHTML = `

            <div class="shop-image">
                Shop Image
            </div>


            <span class="shop-category">
                ${currentShop.category}
            </span>


            <h3>
                ${currentShop.name}
            </h3>


            <p class="shop-info">
                Rating: ${currentShop.rating}
                | Open until ${currentShop.closingTime}
            </p>


            <p class="shop-info">
                Next slot: ${currentShop.nextSlot}
            </p>


            <div class="shop-buttons">

                <a class="details-btn"
                   href="shop-details.html?shop=${currentShop.id}">

                    View Details

                </a>


                <a class="book-btn"
                   href="book.html?shop=${currentShop.id}">

                    Book Now

                </a>

            </div>

        `;



        // STEP 7: Put the completed card inside shopContainer.

        shopContainer.appendChild(shopCard);


    } // End of FOR LOOP


} // End of displayShops function




/* ============================================
   SEARCH AND FILTER SHOPS
   ============================================ */


// This function searches shops by name and category.
// It also checks which category button is selected.

function searchShops() {


    // STEP 1: Get the text entered in the search box.

    let searchText = searchInput.value;



    searchText = searchText.toLowerCase();


    searchText = searchText.trim();


    let filteredShops = [];



    for (let i = 0; i < shops.length; i++) {


        let currentShop = shops[i];

        let shopName = currentShop.name.toLowerCase();

        let matchesName = shopName.includes(searchText);

        let shopCategory = currentShop.category.toLowerCase();

        let matchesCategory = shopCategory.includes(searchText);

        let matchesSelectedCategory = false;

        if (selectedCategory === "All") {

            matchesSelectedCategory = true;

        }

        else if (selectedCategory === "More") {
            if (currentShop.category === "More") {
                matchesSelectedCategory = true;
            }
        }

        else {
                if (currentShop.category === selectedCategory) {
                matchesSelectedCategory = true;
            }
        }

        if (
            (matchesName || matchesCategory) &&
            matchesSelectedCategory
        ) {
            filteredShops.push(currentShop);
        }


    } // End of FOR LOOP



    // STEP 8: Display only the matching shops.

    displayShops(filteredShops);


} // End of searchShops function




/* ============================================
   SEARCH BUTTON EVENT
   ============================================ */


// When the customer clicks the Search button,
// the searchShops function will execute.

searchButton.addEventListener("click", function() {


    // Call the search function.

    searchShops();


});




/* ============================================
   SEARCH WHILE TYPING
   ============================================ */


// When the customer types something in the search box,
// the shop list will automatically update.

searchInput.addEventListener("input", function() {


    // Call the search function.

    searchShops();


});




/* ============================================
   CATEGORY BUTTON EVENTS
   ============================================ */


// Use a FOR LOOP to connect every category button.

for (let i = 0; i < categoryButtons.length; i++) {


    // Get the current category button.

    let currentButton = categoryButtons[i];



    // Add a click event to this button.

    currentButton.addEventListener("click", function() {



        // STEP 1: Remove active class from all buttons.

        for (let j = 0; j < categoryButtons.length; j++) {

            categoryButtons[j].classList.remove("active");

        }



        // STEP 2: Add active class to the clicked button.

        currentButton.classList.add("active");



        // STEP 3: Get the category name from HTML.

        selectedCategory = currentButton.getAttribute("data-category");



        // STEP 4: Display shops from the selected category.

        searchShops();


    });


}




/* ============================================
   DISPLAY ALL SHOPS WHEN PAGE LOADS
   ============================================ */


// When the customer first opens shops.html,
// display all available shops.

displayShops(shops);
