
// Store all shops
let shops = [];

// Store selected category
let selectedCategory = "All";


// Get HTML elements
let shopContainer = document.getElementById("shopContainer");
let searchInput = document.getElementById("searchInput");
let searchButton = document.getElementById("searchButton");
let categoryButtons = document.querySelectorAll(".category-btn");
let resultCount = document.getElementById("resultCount");
let noResult = document.getElementById("noResult");


// Function to protect HTML output
function escapeHtml(text)
{
    let div = document.createElement("div");

    if (text == null)
    {
        text = "";
    }

    div.textContent = text;

    return div.innerHTML;
}


// Load shops from database
function loadShops()
{
    // Create XMLHttpRequest object
    let xhttp = new XMLHttpRequest();

    // Open connection with PHP file
    xhttp.open("GET", "./php/get-shops.php", true);


    // Check server response
    xhttp.onreadystatechange = function()
    {
        if (xhttp.readyState == 4)
        {
            if (xhttp.status == 200)
            {
                // Convert JSON into JavaScript object
                let data = JSON.parse(xhttp.responseText);

                // Check whether data was loaded successfully
                if (data.success == true)
                {
                    shops = data.shops;

                    displayShops(shops);
                }
                else
                {
                    shopContainer.textContent = "Unable to load shops.";
                }
            }
            else
            {
                shopContainer.textContent = "Unable to load shops.";
            }
        }
    };


    // Send request
    xhttp.send();
}


// Display shops on the page
function displayShops(shopList)
{
    // Clear previous shop cards
    shopContainer.innerHTML = "";


    // Update result count
    if (shopList.length == 1)
    {
        resultCount.textContent = "1 shop found";
    }
    else
    {
        resultCount.textContent = shopList.length + " shops found";
    }


    // Check whether shops are available
    if (shopList.length == 0)
    {
        noResult.style.display = "block";

        return;
    }
    else
    {
        noResult.style.display = "none";
    }


    // Display each shop
    for (let i = 0; i < shopList.length; i++)
    {
        let currentShop = shopList[i];


        // Get provider ID
        let providerId = encodeURIComponent(currentShop.provider_id);


        // Create shop card
        let shopCard = document.createElement("div");

        shopCard.className = "shop-card";


        // Check shop opening information
        let hoursText = "Hours not available";

        if (currentShop.closing_time != null && currentShop.closing_time != "")
        {
            hoursText = "Open until " + escapeHtml(currentShop.closing_time);
        }


        // Check shop image
        let imageMarkup = "Shop Image";

        if (currentShop.image != null && currentShop.image != "")
        {
            imageMarkup =
                '<img src="' + escapeHtml(currentShop.image) +
                '" alt="' + escapeHtml(currentShop.shop_name) + '">';
        }


        // Create shop card HTML
        let cardHTML =

            '<div class="shop-image">' +
                imageMarkup +
            '</div>' +

            '<span class="shop-category">' +
                escapeHtml(currentShop.category) +
            '</span>' +

            '<h3>' +
                escapeHtml(currentShop.shop_name) +
            '</h3>' +

            '<p class="shop-info">' +
                hoursText +
            '</p>' +

            // Booking button
            '<div class="shop-buttons">' +

                '<a href="./php/book.php?shop=' + providerId + '" class="book-btn">' +
                    'Book Now' +
                '</a>' +

            '</div>';


        // Add HTML inside shop card
        shopCard.innerHTML = cardHTML;


        // Add shop card to page
        shopContainer.appendChild(shopCard);
    }
}


// Search shops
function searchShops()
{
    // Get search text
    let searchText = searchInput.value.trim().toLowerCase();


    // Store filtered shops
    let filteredShops = [];


    // Check every shop
    for (let i = 0; i < shops.length; i++)
    {
        let currentShop = shops[i];


        // Check shop name
        let shopName = currentShop.shop_name.toLowerCase();

        // Check category
        let categoryName = currentShop.category.toLowerCase();


        let matchesSearch = false;

        let matchesCategory = false;


        // Search by shop name or category
        if (shopName.includes(searchText) || categoryName.includes(searchText))
        {
            matchesSearch = true;
        }


        // Check selected category
        if (selectedCategory == "All")
        {
            matchesCategory = true;
        }
        else if (selectedCategory == "More")
        {
            // More means categories other than the main three
            if (
                categoryName != "barber" &&
                categoryName != "doctor" &&
                categoryName != "dentist"
            )
            {
                matchesCategory = true;
            }
        }
        else if (categoryName == selectedCategory.toLowerCase())
        {
            matchesCategory = true;
        }


        // Add matching shops
        if (matchesSearch == true && matchesCategory == true)
        {
            filteredShops.push(currentShop);
        }
    }


    // Display filtered shops
    displayShops(filteredShops);
}


// Search button click
searchButton.addEventListener("click", function()
{
    searchShops();
});


// Search while typing
searchInput.addEventListener("input", function()
{
    searchShops();
});


// Category button click
for (let i = 0; i < categoryButtons.length; i++)
{
    categoryButtons[i].addEventListener("click", function()
    {
        // Remove active class from all buttons
        for (let j = 0; j < categoryButtons.length; j++)
        {
            categoryButtons[j].classList.remove("active");
        }


        // Add active class to selected button
        this.classList.add("active");


        // Get selected category
        selectedCategory = this.getAttribute("data-category");


        // Search shops again
        searchShops();
    });
}


// Load shops when page opens
loadShops();
