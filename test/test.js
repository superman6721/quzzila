
let user = {user:'paing'}

fetch('test.php', {
    'method':"POST",
    'headers': {
        "Content-type":"application/json; charset=utf-8"
    },
    'body' : JSON.stringify(user)
}).then(function(response) {
    return response.text();
}).then(function(data) {
    console.log(data);
    
})