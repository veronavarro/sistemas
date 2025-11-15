$(document).ready(function() {
    // Load initial Pokemon list
    loadPokemonList();
    
    // Search functionality
    $('#searchBtn').click(function() {
        const query = $('#searchPokemon').val().trim();
        if (query) {
            searchPokemon(query);
        } else {
            loadPokemonList();
        }
    });
    
    // Search on Enter key
    $('#searchPokemon').keypress(function(e) {
        if (e.which === 13) {
            $('#searchBtn').click();
        }
    });
});

function loadPokemonList(offset = 0, limit = 24) {
    $.ajax({
        url: 'api/pokemon.php',
        method: 'GET',
        data: {
            offset: offset,
            limit: limit
        },
        success: function(response) {
            displayPokemonList(response.results);
        },
        error: function() {
            $('#pokemonList').html('<div class="col-12"><p class="text-center text-danger">Error loading Pokemon data. Please try again later.</p></div>');
        }
    });
}

function searchPokemon(query) {
    $.ajax({
        url: 'api/search.php',
        method: 'GET',
        data: {
            q: query
        },
        success: function(response) {
            if (response && response.length > 0) {
                displayPokemonList(response);
            } else {
                $('#pokemonList').html('<div class="col-12"><p class="text-center">No Pokemon found matching your search.</p></div>');
            }
        },
        error: function() {
            $('#pokemonList').html('<div class="col-12"><p class="text-center text-danger">Error searching for Pokemon. Please try again later.</p></div>');
        }
    });
}

function displayPokemonList(pokemonList) {
    const container = $('#pokemonList');
    container.empty();
    
    if (!pokemonList || pokemonList.length === 0) {
        container.html('<div class="col-12"><p class="text-center">No Pokemon found.</p></div>');
        return;
    }
    
    $.each(pokemonList, function(index, pokemon) {
        const card = `
            <div class="col-md-3 col-sm-6">
                <div class="card pokemon-card" onclick="showPokemonDetails('${pokemon.name}')">
                    <img src="${pokemon.image}" class="card-img-top pokemon-image" alt="${pokemon.name}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title pokemon-name">#${pokemon.id} ${pokemon.name}</h5>
                        <div class="pokemon-types">
                            ${pokemon.types.map(type => `<span class="badge type-badge type-${type}">${type}</span>`).join('')}
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.append(card);
    });
}

function showPokemonDetails(name) {
    $.ajax({
        url: 'api/pokemon_detail.php',
        method: 'GET',
        data: {
            name: name
        },
        success: function(response) {
            displayPokemonDetails(response);
            const modal = new bootstrap.Modal(document.getElementById('pokemonModal'));
            modal.show();
        },
        error: function() {
            alert('Error loading Pokemon details. Please try again later.');
        }
    });
}

function displayPokemonDetails(pokemon) {
    const abilities = pokemon.abilities.map(ability => ability.name).join(', ');
    const types = pokemon.types.map(type => type.name).join(', ');
    
    const statsHtml = pokemon.stats.map(stat => 
        `<tr>
            <th>${stat.name.replace('-', ' ').toUpperCase()}</th>
            <td>${stat.value}</td>
        </tr>`
    ).join('');
    
    const html = `
        <div class="text-center">
            <img src="${pokemon.image}" class="modal-pokemon-image" alt="${pokemon.name}">
            <h3 class="mb-3">${pokemon.name.toUpperCase()}</h3>
        </div>
        <table class="table stats-table">
            <thead>
                <tr>
                    <th colspan="2" class="text-center">Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>${pokemon.id}</td>
                </tr>
                <tr>
                    <th>Height</th>
                    <td>${pokemon.height / 10} m</td>
                </tr>
                <tr>
                    <th>Weight</th>
                    <td>${pokemon.weight / 10} kg</td>
                </tr>
                <tr>
                    <th>Types</th>
                    <td>${types}</td>
                </tr>
                <tr>
                    <th>Abilities</th>
                    <td>${abilities}</td>
                </tr>
            </tbody>
        </table>
        <h5>Base Stats</h5>
        <table class="table stats-table">
            <tbody>
                ${statsHtml}
            </tbody>
        </table>
    `;
    
    $('#pokemonModalBody').html(html);
}