document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('trad-advance-search-bar');
    const resultContainer = document.getElementById('trad-advance-search-results');

    // Fetch search data from WordPress REST API
    const fetchSearchData = async (query) => {
        try {
            const response = await fetch(`/wp-json/wp/v2/search?search=${query}`);
            return await response.json();
        } catch (error) {
            console.error('Error fetching search data:', error);
            return [];
        }
    };

    // Listen to the input event on the search bar
    searchInput.addEventListener('input', async () => {
        const query = searchInput.value.toLowerCase();
        
        // Hide the results container if the input is empty
        if (!query) {
            resultContainer.classList.add('trad-advance-search-hidden');
            resultContainer.innerHTML = '';
            document.querySelector('.trad-advance-search-results-container').style.border = "none";
            return;
        } else {
            resultContainer.classList.remove('trad-advance-search-hidden');
        }

        const results = await fetchSearchData(query);

        if (results && results.length > 0) { 
            console.log('result', results);
            document.getElementById('trad-advance-search-results').style.display = "block";
        } else {
            document.getElementById('trad-advance-search-results').style.display = "none";
        }

        // Clear previous results
        resultContainer.innerHTML = '';

        // If results are found, display them
        if (results.length > 0) {
            results.forEach(item => {
                const resultItem = document.createElement('div');
                resultItem.classList.add('trad-advance-search-result-item');
                resultItem.textContent = item.title; // Show the title
                resultItem.dataset.url = item.url;  // Use the correct URL field

                // Redirect to the result's URL when clicked
                resultItem.addEventListener('click', () => {
                    window.location.href = item.url;
                });

                resultContainer.appendChild(resultItem);
            });
        } else {
            // Show a no results message if no matches were found
            resultContainer.innerHTML = '<div class="trad-advance-search-no-results">No results found</div>';
        }
    });
});
