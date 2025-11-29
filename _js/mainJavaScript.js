function btnClick() { 
    var buttonID = document.getElementById("btnAboutUs").id.toString(); 

    //alert(buttonID); 
    if (buttonID == "btnAboutUs") {
        //document.location.href = "./aboutUs.html";
        window.location = "./about.html";
    }
    else if (buttonID == "btnCbseDisclosure") {
        window.location = "./cbseDisclosure.html";
    }
    else {
        console.write("Error Calling Page");
    }
}

function btnClickOpenNewWindow(url) {
    MyPopUpWindow = window.open(url, 'Pay Fee Online', 'directories=no, titlebar=no, toolbar=no, location=no, status=no, menubar=no, resizable=no, width=500, height=600');
    return false;
}