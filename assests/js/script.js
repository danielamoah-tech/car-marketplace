const searchForm = document.getElementById("search-form");

searchForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const brand = document
        .getElementById("brand-search")
        .value.toLowerCase().trim();

    const maxPrice = document
        .getElementById("price-search")
        .value;

    const cars = document.querySelectorAll(".car-card");

    let found = 0;

    cars.forEach(function(car) {

        const carBrand = car.dataset.brand;
        const carPrice = Number(car.dataset.price);

        const matchesBrand =
            brand === "" || carBrand.includes(brand);

        const matchesPrice =
            maxPrice === "" || carPrice < Number(maxPrice);

        if (matchesBrand && matchesPrice) {
            car.style.display = "block";
            found++;
        } else {
            car.style.display = "none";
        }

    });

    document.getElementById("no-results").hidden =
        found !== 0;

});