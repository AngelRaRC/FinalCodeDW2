//seleccionando elementos del DOM
const botonEnviar = document.getElementById("boton_enviar");
const formulario = document.querySelector("form");
const nombre = document.getElementById("nombre");
const tipo = document.getElementById("tipo");
const capacidad = document.getElementById("capacidad");
const botonCancelar = document.getElementById("boton_cancelar");
const botonNuevo = document.getElementById("boton_nuevo");
const botonEditar = document.querySelectorAll(".editar");
const idContainer = document.querySelectorAll(".id_container");
const imagen = document.getElementById("imagen");

//obtener datos mediante la API
function obtenerDatosrecinto(id){
    fetch(`fragmentos/listado.php?id=${id}`).
    then(response => response.json()).
    then(datos =>{
        nombre.value = datos.nombre;
        capacidad.value = datos.capacidad;
        tipo.value = datos.tipo;
    }).catch(error => console.log("Error en la respuesta ",error));
}

//evento para el boton editar
if(botonEditar){
    botonEditar.forEach((elemento, indice )=>{
        const id = idContainer[indice].dataset.id;
        elemento.addEventListener("click",function(){
            formulario.classList.remove("oculto");
            obtenerDatosrecinto(id);
            formulario.action = "recintos/gestionar_recintos.php?accion=editar&id="+id;
            botonEnviar.textContent = "Actualizar recinto";
            imagen.required= false;
            botonNuevo.textContent = "Ocultar formulario";

    })});
}

//evento para el boton cancelar
botonCancelar.addEventListener("click",function(){
    nombre.value = "";
    capacidad.value = "";
    tipo.value = "";
    formulario.action = "recintos/gestionar_recintos.php?accion=agregar";
    botonEnviar.textContent = "Agregar recinto";
    imagen.required = true;
})

botonNuevo.addEventListener("click",function(){
    formulario.classList.toggle("oculto");
    if(botonNuevo.textContent === "Nuevo"){
        botonNuevo.textContent = "Ocultar Formulario";
    }else{
        botonNuevo.textContent = "Nuevo";
    }
})








