function request_handler(data, type = 'json') {
    const url = data.url ? data.url : null;
    const options = data.options ? data.options : {};

    return fetch(url, options)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
            return response[type](); 
        });
}



    function empty_selects(action) {
        if (action == 'states') {
            $('#lgas').innerHTML = "<option value=''> -- SELECT -- </option>"
            $('#wards').innerHTML = "<option value=''> -- SELECT -- </option>"
            $('#polling_units').innerHTML = "<option value=''> -- SELECT -- </option>"
        }
        if (action == 'lgas') {
            $('#wards').innerHTML = "<option value=''> -- SELECT -- </option>"
            $('#polling_units').innerHTML = "<option value=''> -- SELECT -- </option>"
        }
        if (action == 'wards') {
            $('#polling_units').innerHTML = "<option value=''> -- SELECT -- </option>"
        }
    }