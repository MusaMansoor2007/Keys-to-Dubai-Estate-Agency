$(document).ready(function () {

    $("#btnSubmit").on("click", function () {
        //METHOD to handle click event of submit button
        //@var:  userDetails  JSON   data for new user

        //get the user details from the form
        let userDetails = gatherData();

        //test if there is something to send
        if (userDetails !== null) {
            //send the data to the PHP script
            sendSignupData("../php/account/signup.php", JSON.stringify(userDetails));
        }

    })

    function gatherData() {
        //FUNCTION to gather validated data from the form
        let valid = true;

        //check validation of each fields
        valid = validate($('#email'), "email");

        //validate password
        if (!(validate($('#pwd1'), "password"))) {
            valid = false
        }

        //validate firstname
        if (!(validate($('#firstname'), "name"))) {
            valid = false
        }
        //validate surname
        if (!(validate($('#surname'), "name"))) {
            valid = false
        }
        //validate phonenumber
        if (!(validate($('#phonenumber'), "phonenumber"))) {
            valid = false
        }

        //check passwords are the same
        if ($('#pwd1').val() !== $('#pwd2').val() || $('#pwd1').val().length == 0) {
            valid = false
            //turn the box red by applying a style
            $('#pwd1').removeClass("validationCorrect")
            $('#pwd1').addClass("validationError")
            $('#pwd2').removeClass("validationCorrect")
            $('#pwd2').addClass("validationError")

        }
        else {
            //turn the box white by applying a style
            $('#pwd1').addClass("validationCorrect")
            $('#pwd1').removeClass("validationError")
            $('#pwd2').addClass("validationCorrect")
            $('#pwd2').removeClass("validationError")

        }

        if (valid) {
            //data is valid so create JSON to send
            userDetails = {
                email: $('#email').val(),
                firstname: $('#firstname').val(),
                lastname: $('#surname').val(),
                postcode: $('#phonenumber').val(),
                password: $('#pwd1').val()
            }
        }
        else {
            userDetails = null
        }

        return userDetails
    }

    function sendSignupData(phpScript, dataToSend) {
        /*FUNCTION to send data and handle the response
        @param dataToSend  JSON    collection to send 
        @param phpScript   string  path to the php file
        @var   jxhr        object  instance of a POST request
        */

        //POST the data to the PHP script  
        var jqxhr = $.post(phpScript, dataToSend,
            function (responseJSON) {
                /*
                CALLBACK function to handleResponse
                @param responseJSON object data returned 
                */

                //check the response code
                switch (responseJSON.successCode) {
                    case 1:
                        //success, so go to flashcards
                        window.location.assign("login.html");
                        break;
                    default:
                        //show the response message
                        alert(responseJSON.message)
                }
            } //END of callback function
        ) //END of POST             
    } //END of function 
})