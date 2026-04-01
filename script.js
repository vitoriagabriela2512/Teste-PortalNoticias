function toggleTheme(){
 document.body.classList.toggle("dark");
}

fetch("https://api.open-meteo.com/v1/forecast?latitude=-23.5&longitude=-46.6&current_weather=true")
.then(r=>r.json())
.then(d=>{
 document.getElementById("tempo").innerHTML="🌡️ "+d.current_weather.temperature+"°C";
});