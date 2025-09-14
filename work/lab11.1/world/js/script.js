window.addEventListener("load", function () {
    let button = document.getElementById("submit");


    function cityToHtml(city) {
        let html = "<div>";
        html += "<h3>" + city.name + "</h3>";
        html += "<p>Country Code: " + city.countrycode + "</p>";
        html += "<p>District: " + city.district + "</p>";
        html += "<p>Population: " + city.population + "</p>";
        html += "</div>";
        return html;
    }
    
    function success(cities) {
        if (cities.length === 0) {
            document.getElementById("cities").innerHTML = "<h3>None found.</h3>";
        }
        else {
            let city = "";
    
            for (let i = 0; i < cities.length; i++) {
                city += cityToHtml(cities[i]);
            }

            document.getElementById("cities").innerHTML = city;
        }
    }

    
    button.addEventListener("click", function (event) {
        let min = document.getElementById("min").value;
        let max = document.getElementById("max").value;

        let url = "worlds.php?min=" + min + "&max=" + max;

        fetch(url, {
                credentials: 'include'
            })
            .then(response => response.json())
            .then(success)
    });
});