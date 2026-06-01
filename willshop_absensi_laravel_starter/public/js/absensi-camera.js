(function(){
    const app = document.getElementById('absensiApp');
    if(!app) return;

    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const statusBox = document.getElementById('statusBox');
    const btnStart = document.getElementById('btnStart');
    const btnCapture = document.getElementById('btnCapture');
    const btnUploadManual = document.getElementById('btnUploadManual');
    const fotoFile = document.getElementById('fotoFile');

    let stream = null;
    let lastPosition = null;

    function setStatus(message, type='secondary'){
        statusBox.className = 'alert alert-' + type;
        statusBox.textContent = message;
    }

    function haversine(lat1, lon1, lat2, lon2){
        const R = 6371000;
        const dLat = (lat2-lat1) * Math.PI/180;
        const dLon = (lon2-lon1) * Math.PI/180;
        const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLon/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function getLocation(){
        return new Promise((resolve, reject)=>{
            if(!navigator.geolocation) reject(new Error('Browser tidak mendukung GPS.'));
            navigator.geolocation.getCurrentPosition(resolve, reject, {enableHighAccuracy:true, timeout:15000, maximumAge:0});
        });
    }

    async function validateGps(){
        setStatus('Mengambil titik GPS...', 'info');
        const pos = await getLocation();
        const lat = pos.coords.latitude;
        const long = pos.coords.longitude;
        const accuracy = pos.coords.accuracy;
        const officeLat = Number(app.dataset.officeLat);
        const officeLong = Number(app.dataset.officeLong);
        const radius = Number(app.dataset.radius);
        const distance = haversine(lat, long, officeLat, officeLong);

        if(accuracy > 20){
            throw new Error(`Sinyal GPS kurang akurat (${Math.round(accuracy)} meter), silakan coba lagi.`);
        }
        if(distance > radius){
            throw new Error(`Anda berada di luar area absensi. Jarak Anda ${Math.round(distance)} meter dari toko.`);
        }

        lastPosition = {lat, long, accuracy};
        setStatus(`GPS valid. Jarak ${Math.round(distance)} meter, akurasi ${Math.round(accuracy)} meter.`, 'success');
        return lastPosition;
    }

    async function startCamera(){
        stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'}, audio:false});
        video.srcObject = stream;
        btnCapture.disabled = false;
    }

    function drawWatermark(ctx, width, height, meta){
        const pad = 18;
        const lines = [
            meta.toko,
            `${meta.nama} / ${meta.karyawanId}`,
            new Date().toLocaleString('id-ID', {hour12:false}),
            `Lat: ${meta.lat.toFixed(7)}, Long: ${meta.long.toFixed(7)}`,
            `Status: ${meta.mode}`
        ];
        ctx.font = '18px Arial';
        ctx.textBaseline = 'top';
        const boxHeight = lines.length * 26 + 18;
        ctx.fillStyle = 'rgba(0,0,0,.55)';
        ctx.fillRect(0, height - boxHeight, width, boxHeight);
        ctx.fillStyle = '#fff';
        lines.forEach((line, i)=> ctx.fillText(line, pad, height - boxHeight + pad + (i*25)));
    }

    function captureBase64(){
        const width = video.videoWidth || 720;
        const height = video.videoHeight || 540;
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, width, height);
        drawWatermark(ctx, width, height, {
            toko: app.dataset.toko,
            nama: app.dataset.nama,
            karyawanId: app.dataset.karyawanId,
            mode: app.dataset.mode,
            lat: lastPosition.lat,
            long: lastPosition.long
        });
        return canvas.toDataURL('image/jpeg', 0.9);
    }

    async function sendAttendance(base64=null, file=null){
        if(!lastPosition) await validateGps();
        const fd = new FormData();
        fd.append('lat', lastPosition.lat);
        fd.append('long', lastPosition.long);
        fd.append('accuracy', lastPosition.accuracy);
        if(base64) fd.append('foto_base64', base64);
        if(file) fd.append('foto_file', file);

        setStatus('Mengirim data absensi...', 'info');
        const res = await fetch(app.dataset.endpoint, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': app.dataset.csrf, 'Accept': 'application/json'},
            body: fd
        });
        const json = await res.json().catch(()=>({message:'Gagal menghubungi server.'}));
        if(!res.ok){
            const errors = json.errors ? Object.values(json.errors).flat().join(' ') : json.message;
            throw new Error(errors || 'Absensi gagal.');
        }
        setStatus(`${json.message} Status: ${json.data.status_masuk || json.data.status_pulang}. Potongan: Rp ${Number(json.data.total_potongan_harian || 0).toLocaleString('id-ID')}`, 'success');
        setTimeout(()=> window.location.href='/karyawan/dashboard', 1200);
    }

    btnStart?.addEventListener('click', async function(){
        try{
            await validateGps();
            setStatus('Membuka kamera...', 'info');
            await startCamera();
            setStatus('Kamera aktif. Silakan ambil foto.', 'success');
        }catch(e){
            setStatus(e.message || 'GPS/kamera tidak bisa digunakan.', 'danger');
        }
    });

    btnCapture?.addEventListener('click', async function(){
        try{
            const base64 = captureBase64();
            await sendAttendance(base64, null);
        }catch(e){
            setStatus(e.message || 'Gagal mengirim absensi.', 'danger');
        }
    });

    btnUploadManual?.addEventListener('click', async function(){
        try{
            const file = fotoFile.files[0];
            if(!file) throw new Error('Pilih foto terlebih dahulu.');
            await validateGps();
            await sendAttendance(null, file);
        }catch(e){
            setStatus(e.message || 'Upload manual gagal.', 'danger');
        }
    });
})();
