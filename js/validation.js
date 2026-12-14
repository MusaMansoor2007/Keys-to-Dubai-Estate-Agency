function validate(inputBox, type) {
        /*FUNCTION to send handle the validation for any field
        @param inputBox    HTML element  container for the data 
        @param type        string        type of vlidation to perform
        
        @var   valid       boolean       switch for validity   
        @var   pattern     regEx object  Regex pattern for testing
        */
        let valid = true
        let pattern = /0/

        //test email
        if (type == "email") {
            pattern = /^[\w.-]+@[a-zA-Z]+\.[a-zA-Z]{2,}$/

            //test the pattern
            if (!pattern.test(inputBox.val())) {
                valid = false
            }
        }

        //test name
        if (type == "name") {
            pattern = /^[a-zA-Z]+$/
            //test the pattern
            if (!pattern.test(inputBox.val())) {
                valid = false
            }
        }

        //test phonenumber
        if (type == "phonenumber") {
            pattern = /^\+?\d[\d\s().-]{7,}$/
            //test the pattern
            if (!pattern.test(inputBox.val())) {
                valid = false
            }
        }

        //test password
        if (type == "password") {
            pattern = /\w+-\w+-\w+$/
            //test the pattern
            if (!pattern.test(inputBox.val())) {
                valid = false
            }
        }

        //add the correct highlighting
        if (valid) {
            //turn the box white by applying a style
            inputBox.addClass("validationCorrect")
            inputBox.removeClass("validationError")
        }
        else {
            //turn the box red by applying a style
            inputBox.removeClass("validationCorrect")
            inputBox.addClass("validationError")
        }

        return valid
    }


function formatDate(date) {
    //function to convert date to correct format for database
    /*
      @param: date   string  date from date box
      @var  : d      object  date object
      @var  : month  string  holds the month
      @var  : day    string  holds the day
      @var  : year   string  holds the year
      return dd-mm-yyyy
    */
    
    //get day month and year
    let month = (date.getMonth() + 1).toString();
    let day   = date.getDate().toString();
    let year  = date.getFullYear().toString();

    //pad day and month if necessary
    if (month.length < 2) {
        month = '0' + month;  
    } 
    if (day.length < 2) {
       day = '0' + day;   
    }

    return year + "-" + month + "-" + day;
}