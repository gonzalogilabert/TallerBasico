//permite crear comentarios--> Esto es un cpodigo JS
document.writeln("hola mundo javascript");
document.getElementById("mensaje").innerText = "¡Este es mi mensaje 1!";
document.getElementById("mensaje2").innerText = "¡Este es mi mensaje 2!";
document.getElementById("mensaje3").innerText = "¡Este es mi mensaje 3!";


const MiFecha = new Date();
document.getElementById("fecha").innerText = MiFecha.toLocaleDateString();



//funcion Saludar
function Saludo() {
  alert("hola Gonzalo, eres increible!!!");
}

//funcion adios
function Adios() {
  alert("Gracias gonzaloo")
}

Saludo();
Adios();

var Numero1 = 56;
var Numero2 = 78;
var Resultado = Numero1 + Numero2;

if (resultado > 150) {
  document.getElementById("resultado").innerText = "el resultado es mayor a 150";
}
else if (resultado > 200) {
  document.getElementById("resultado").innerText = "el resultado es menor a 200";
}
else {
  document.getElementById("resultado").innerText = "el resultado es menor a 150"
}

let nombre="Gonzalo";
let apellido1="Gilabert";
let apellido2="Garcia";
let saludo="Bienvenido";

const PI=3.14;

console.log(PI);
console.log(nombre);
console.log(apellido1);
console.log(apellido2);

let fruta=["manzana", "pera", "melocotones", "sandía"];

milog(fruta[0]);
milog(fruta[1]);
milog(fruta[2]);

let alumno={
  nombre: "Gonzalo",
  apellido1:"Gilabert",
  apellido2: "García",
  edad:21,
  estudios:"Desarrollo aplicaciones web"
}