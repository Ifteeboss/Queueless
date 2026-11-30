let shops = [];
let selectedCategory = "All";

const shopContainer = document.getElementById("shopContainer");
const searchInput = document.getElementById("searchInput");
const searchButton = document.getElementById("searchButton");
const categoryButtons = document.querySelectorAll(".category-btn");
const resultCount = document.getElementById("resultCount");
const noResult = document.getElementById("noResult");

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
}

async function loadShops() {
    try {
        const response = await fetch("./php/get-shops.php");
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Failed to load shops.");
        }

        shops = data.shops;
        displayShops(shops);
    } catch (error) {
        console.error("Error loading shops:", error);
        shopContainer.textContent = "Unable to load shops.";
    }
}

function displayShops(shopList) {
    shopContainer.innerHTML = "";
    resultCount.textContent = shopList.length + (shopList.length === 1 ? " shop found" : " shops found");

    if (shopList.length === 0) {
        noResult.style.display = "block";
        return;
    }

    noResult.style.display = "none";

    for (const currentShop of shopList) {
        const shopCard = document.createElement("div");
        shopCard.className = "shop-card";

        const hoursText = currentShop.closing_time
            ? `Open until ${escapeHtml(currentShop.closing_time)}`
            : "Hours not available";

        const imageMarkup = currentShop.image
            ? `<img src="${escapeHtml(currentShop.image)}" alt="${escapeHtml(currentShop.shop_name)}">`
            : "Shop Image";

        shopCard.innerHTML = `
            <div class="shop-image">${imageMarkup}</div>
            <span class="shop-category">${escapeHtml(currentShop.category)}</span>
            <h3>${escapeHtml(currentShop.shop_name)}</h3>
            <p class="shop-info">${hoursText}</p>
            <div class="shop-buttons">
                <a href="./php/shop-details.php?shop=${encodeURIComponent(currentShop.provider_id)}">
                    View Details
                </a>
            </div>
        `;

        shopContainer.appendChild(shopCard);
    }
}

function searchShops() {
    const searchText = searchInput.value.trim().toLowerCase();

    const filteredShops = shops.filter(function (currentShop) {
        const matchesSearch =
            currentShop.shop_name.toLowerCase().includes(searchText) ||
            currentShop.category.toLowerCase().includes(searchText);

        const matchesCategory =
            selectedCategory === "All" || currentShop.category === selectedCategory;

        return matchesSearch && matchesCategory;
    });

    displayShops(filteredShops);
}

searchButton.addEventListener("click", searchShops);
searchInput.addEventListener("input", searchShops);

for (const button of categoryButtons) {
    button.addEventListener("click", function () {
        for (const btn of categoryButtons) {
            btn.classList.remove("active");
        }

        button.classList.add("active");
        selectedCategory = button.getAttribute("data-category");
        searchShops();
    });
}

loadShops();
