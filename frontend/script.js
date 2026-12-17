
const API_URL = window.APP_CONFIG.API_URL;

const input_name = document.getElementById("name");
const input_email = document.getElementById("email");
const input_message = document.getElementById("message");
const button_submit = document.getElementById("button_submit");
const send_message = document.querySelector(".send_message");
const tooltip = document.getElementById("message-tip");

input_message.addEventListener("input", () => tooltip.classList.add("visible"));
input_message.addEventListener("blur", () => tooltip.classList.remove("visible"));

button_submit.addEventListener("click", async function(event) {
    event.preventDefault();
    showMessage("");

    if(!validateForm()) return;

    const data = {
        nombre: input_name.value,
        email: input_email.value,
        mensaje: input_message.value
    };

    button_submit.disabled = true;

    try{
        const response = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if(!response.ok){
            if(result.errores){
                const fields = { nombre: input_name, email: input_email, mensaje: input_message };
                for(const [key, message] of Object.entries(result.errores)){
                    if(fields[key]) showError(fields[key], message);
                }
            }
            showMessage("Gracias por contactarnos :)");
            return;
        }

        showMessage(result.mensaje);
        document.querySelector("form").reset();

    }catch(error){
        console.error("Error al enviar el formulario:", error);
        showMessage("Error al enviar el formulario");
    }finally{
        button_submit.disabled = false;
    }

});


function validateForm(){

    let isValid = true;

    // Limpiar errores previos
    for(const input of [input_name, input_email, input_message]){
        showError(input, "");
    }

    // Validación de campos vacíos
    for(const input of [input_name, input_message]){
        if(input.value.trim() === ""){
            showError(input, "Este campo es obligatorio");
            isValid = false;
        }
    }
    
    // Validación de email
    const email_regex = /^[^\s@]+@[^\s@.]+\.[^\s@]+$/;

    if(input_email.value !== "" && !email_regex.test(input_email.value)){
        showError(input_email, "Correo electrónico inválido");
        isValid = false;
    }

    return isValid;
}

function showError(input, message){
    const errorSpan = input.parentElement.querySelector(".inputError");
    errorSpan.textContent = message;
}

function showMessage(message){
    send_message.textContent = message;
}