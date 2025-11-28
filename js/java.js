function err(men, tcl){
    document.getElementById("men").innerHTML = men;
    document.getElementById("men").style.display = "block";
    document.getElementById("men").style.opacity = "0"; // Empieza invisible
    if(tcl==1){
        document.getElementById("men").style.backgroundColor = "#6d6ddfff";
    }
    else if(tcl==2){
        document.getElementById("men").style.backgroundColor = "#d46060ff";
    }
    else{
        document.getElementById("men").style.backgroundColor = "#10ea38ff";
    }
    setTimeout(function(){
        document.getElementById("men").style.opacity = "1"; // Animación de entrada
    }, 10); // Pequeño retardo para que el navegador aplique el cambio

    setTimeout(function(){
        document.getElementById("men").style.opacity = "0";
        setTimeout(function(){
            document.getElementById("men").style.display = "none";
        }, 500); // Espera la transición de salida
    }, 3000);
}