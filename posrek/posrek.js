const wc = document.querySelectorAll(".wc");
const recenze_bar = document.getElementById("recenze");
const add_bar = document.getElementById("add");
const close = document.querySelectorAll(".close");
const recenze = document.querySelectorAll(".recenze_item");
const wc_id = document.getElementById("wc_id");
const prumer = document.getElementById("prumer");
const strankovani = document.getElementById("strankovani");

let vybrane = [];



for (let i = 0; i < wc.length; i++) {
    wc[i].onclick = function () {
        let id = wc[i].id;

        if (wc_id) {
            wc_id.value = id;
        }

        vybrane = [];
        let soucet = 0;

        for (let j = 0; j < recenze.length; j++) {
            let recenze_wc = recenze[j].getAttribute("data-wc");
            let rating = Number(recenze[j].getAttribute("data-rating"));

            if (recenze_wc == id) {
                vybrane.push(recenze[j]);
                soucet = soucet + rating;
            }
        }

        if (vybrane.length > 0) {
            let avg = soucet / vybrane.length;
            prumer.innerText = "Průměr: " + avg.toFixed(1) + " / 5";
        } else {
            prumer.innerText = "Zatím bez hodnocení";
        }
        show_stranka(1);
        add_bar.style.display = "none";
        recenze_bar.style.display = "block";
    };
}

function show_stranka(stranka) {
    for (let i = 0; i < recenze.length; i++) {
        recenze[i].style.display = "none";
    }

    let start = (stranka - 1) * 5;
    let end = start + 5;

    for (let i = start; i < end; i++) {
        if (vybrane[i]) {
            vybrane[i].style.display = "block";
        }
    }

    strankovani.innerHTML = "";
    let pocet_stranek = Math.ceil(vybrane.length / 5);

    if (pocet_stranek > 1) {
        for (let s = 1; s <= pocet_stranek; s++) {
            let class_ = "stranka_button";
            if (s == stranka) {
                class_ = "stranka_button_active";
            }
            strankovani.innerHTML += '<button class="' + class_ + '" onclick="show_stranka(' + s + ')">' + s + '</button>';
        }
    }
}

for (let i = 0; i < close.length; i++) {
    close[i].onclick = function () {
        recenze_bar.style.display = "none";
        add_bar.style.display = "none";
    };
}

document.getElementById("map").ondblclick = function () {
    add_bar.style.display = "block";
    recenze_bar.style.display = "none";
};