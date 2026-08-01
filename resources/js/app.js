import './bootstrap';


// Browser autoplay policy ko bypass karne ke liye
document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('bg-video');
    if (video) {
        video.muted = true;
        video.play().catch(error => console.log("Video autoplay blocked:", error));
    }
});

function sb() {
    return {
        pg: 'home', sMob: false, sCart: false, sAuth: false, sChat: false, sSzP: false,
        am: 'login', usr: { name: 'Guest', email: '' }, // Default Guest rakha taaki null na ho
        af: { name: '', email: '', pw: '' },
        ct: [], wl: [],
        tst: [], tId: 0,
        selSz: 'M', selSt: 'standard', stA: 0,
        sProd: null,
        trSlf: null, trPid: null, trProc: false, trRes: null, trGal: [],
        pSz: null, szR: '', szF: { h: 165, w: 55, b: 88, wa: 72 },
        cMs: [{ f: 'bot', t: 'Hi! I\'m your AI Stylist. Ask about fashion, styling, or sustainability!' }],
        cIn: '', qPr: ['Suggest a party outfit', 'Best summer fabric', 'How to style a kurta?', 'Eco-friendly brands?'],
        flt: { cat: 'all', eco: 0, srt: 'def' },
        dTab: 'orders',
        mmTop: null, mmBot: null, mmAcc: null,
        checkoutForm: { name: '', phone: '', address: '' },
        nvs: [
            { p: 'home', l: 'Home' }, { p: 'coll', l: 'Collections' }, { p: 'tryon', l: 'AR Try-On' }, 
            { p: 'mixmatch', l: 'Mix-Match' }, { p: 'vendors', l: 'Vendors' }, { p: 'eco', l: 'Eco-Meter' }, 
            { p: 'prel', l: 'Pre-Loved' }, { p: 'stl', l: 'Shop Look' }, { p: 'abt', l: 'About' }
        ],
        cats: ['all', 'kurta', 'saree', 'dress', 'ensemble', 'accessory'],
        prods: [
            { id: 1, title: 'Rose Petal Kurta', desc: 'Hand-embroidered rose motifs on organic cotton.', price: 4500, eco: 8, cat: 'kurta', vid: 1, stch: ['standard', 'custom', 'premium'], image: 'https://picsum.photos/seed/sb-kurta1/400/500', imgs: ['https://picsum.photos/seed/sb-kurta1/400/500', 'https://picsum.photos/seed/sb-kurta1b/400/500', 'https://picsum.photos/seed/sb-kurta1c/400/500'] },
            { id: 2, title: 'Midnight Silk Saree', desc: 'Pure mulberry silk with zari border.', price: 8500, eco: 7, cat: 'saree', vid: 2, stch: ['standard', 'custom', 'premium'], image: 'https://picsum.photos/seed/sb-saree1/400/500', imgs: ['https://picsum.photos/seed/sb-saree1/400/500', 'https://picsum.photos/seed/sb-saree1b/400/500'] },
            { id: 3, title: 'Lavender Dream Dress', desc: 'Flowy lavender dress in Tencel fabric.', price: 3200, eco: 9, cat: 'dress', vid: 3, stch: ['standard', 'custom'], image: 'https://picsum.photos/seed/sb-dress1/400/500', imgs: ['https://picsum.photos/seed/sb-dress1/400/500', 'https://picsum.photos/seed/sb-dress1b/400/500'] },
            { id: 4, title: 'Golden Ensemble Set', desc: 'Co-ord set with gold thread work on khadi.', price: 6800, eco: 7, cat: 'ensemble', vid: 1, stch: ['standard', 'custom', 'premium'], image: 'https://picsum.photos/seed/sb-ens1/400/500', imgs: ['https://picsum.photos/seed/sb-ens1/400/500', 'https://picsum.photos/seed/sb-ens1b/400/500'] },
            { id: 5, title: 'Jasmine White Kurta', desc: 'Minimalist white kurta in breathable linen.', price: 2800, eco: 10, cat: 'kurta', vid: 4, stch: ['standard', 'custom'], image: 'https://picsum.photos/seed/sb-kurta2/400/500', imgs: ['https://picsum.photos/seed/sb-kurta2/400/500', 'https://picsum.photos/seed/sb-kurta2b/400/500'] },
            { id: 6, title: 'Peacock Saree Collection', desc: 'Hand-painted peacock motifs on bamboo silk.', price: 12000, eco: 9, cat: 'saree', vid: 2, stch: ['standard', 'premium'], image: 'https://picsum.photos/seed/sb-saree2/400/500', imgs: ['https://picsum.photos/seed/sb-saree2/400/500'] },
            { id: 7, title: 'Blush Coord Set', desc: 'Soft blush co-ord in organic cotton blend.', price: 3500, eco: 8, cat: 'ensemble', vid: 3, stch: ['standard', 'custom'], image: 'https://picsum.photos/seed/sb-ens2/400/500', imgs: ['https://picsum.photos/seed/sb-ens2/400/500'] },
            { id: 8, title: 'Emerald Maxi Dress', desc: 'Floor-length emerald dress in recycled polyester.', price: 5200, eco: 6, cat: 'dress', vid: 5, stch: ['standard', 'custom', 'premium'], image: 'https://picsum.photos/seed/sb-dress2/400/500', imgs: ['https://picsum.photos/seed/sb-dress2/400/500'] },
            { id: 9, title: 'Pearl Drop Earrings', desc: 'Handcrafted pearl earrings with brass base.', price: 1200, eco: 9, cat: 'accessory', vid: 6, stch: ['standard'], image: 'https://picsum.photos/seed/sb-ear1/400/500', imgs: ['https://picsum.photos/seed/sb-ear1/400/500'] },
            { id: 10, title: 'Silk Dupatta Scarf', desc: 'Hand-woven silk dupatta with botanical prints.', price: 1800, eco: 8, cat: 'accessory', vid: 4, stch: ['standard', 'custom'], image: 'https://picsum.photos/seed/sb-scarf1/400/500', imgs: ['https://picsum.photos/seed/sb-scarf1/400/500'] },
            { id: 11, title: 'Terracotta Kurta Set', desc: 'Earth-toned kurta set in handloom cotton.', price: 4100, eco: 9, cat: 'kurta', vid: 1, stch: ['standard', 'custom', 'premium'], image: 'https://picsum.photos/seed/sb-kurta3/400/500', imgs: ['https://picsum.photos/seed/sb-kurta3/400/500'] },
            { id: 12, title: 'Celestial Night Saree', desc: 'Deep navy saree with starburst embroidery.', price: 9500, eco: 7, cat: 'saree', vid: 2, stch: ['standard', 'premium'], image: 'https://picsum.photos/seed/sb-saree3/400/500', imgs: ['https://picsum.photos/seed/sb-saree3/400/500'] }
        ],
        vens: [{ id: 1, name: 'Ayesha Crafts', loc: 'Lucknow' }, { id: 2, name: 'Silk Heritage', loc: 'Varanasi' }, { id: 3, name: 'Tencel Tales', loc: 'Bangalore' }, { id: 4, name: 'Khadi Collective', loc: 'Ahmedabad' }, { id: 5, name: 'ReFashion Lab', loc: 'Delhi' }, { id: 6, name: 'Artisan Jewels', loc: 'Jaipur' }],
        lbk: [
            { t: 'Spring Blossoms', d: 'Fresh pastels and floral motifs.', img: 'https://picsum.photos/seed/sb-look1/400/500', prods: [1, 3, 5] },
            { t: 'Evening Elegance', d: 'Rich silks and gold accents.', img: 'https://picsum.photos/seed/sb-look2/400/500', prods: [2, 4, 9] },
            { t: 'Sustainable Chic', d: 'Eco-conscious styling.', img: 'https://picsum.photos/seed/sb-look3/400/500', prods: [5, 3, 10] },
            { t: 'Heritage Revival', d: 'Traditional crafts reimagined.', img: 'https://picsum.photos/seed/sb-look4/400/500', prods: [11, 2, 7] },
            { t: 'Power Pastels', d: 'Pastels that make a bold statement.', img: 'https://picsum.photos/seed/sb-look5/400/500', prods: [3, 7, 6] }
        ],
        stl: [
            { id: 1, img: 'https://picsum.photos/seed/sb-stl1/400/500', cap: 'Festive elegance — kurta + pearl drops + silk dupatta.', tp: [1, 9, 10] },
            { id: 2, img: 'https://picsum.photos/seed/sb-stl2/400/500', cap: 'Summer brunch — lavender dress + terracotta accessories.', tp: [3, 11] },
            { id: 3, img: 'https://picsum.photos/seed/sb-stl3/400/500', cap: 'Celebration ready — golden ensemble + handcrafted earrings.', tp: [4, 9] },
            { id: 4, img: 'https://picsum.photos/seed/sb-stl4/400/500', cap: 'Minimalist Monday — white kurta + silk dupatta.', tp: [5, 10] },
            { id: 5, img: 'https://picsum.photos/seed/sb-stl5/400/500', cap: 'Evening glamour — midnight saree + pearl accessories.', tp: [2, 9, 10] }
        ],
        plLst: [
            { id: 1, title: 'Pre-Loved Rose Kurta', desc: 'Gently worn once. Like new.', img: 'https://picsum.photos/seed/sb-pl1/400/500', price: 2200, eco: 9, cond: 'Excellent', st: 'active' },
            { id: 2, title: 'Vintage Silk Saree', desc: 'Heirloom quality, 3 years old.', img: 'https://picsum.photos/seed/sb-pl2/400/500', price: 4500, eco: 8, cond: 'Very Good', st: 'active' },
            { id: 3, title: 'Second-Life Dress', desc: 'Worn twice. No visible wear.', img: 'https://picsum.photos/seed/sb-pl3/400/500', price: 1600, eco: 9, cond: 'Like New', st: 'active' },
            { id: 4, title: 'Resold Ensemble', desc: 'Khadi co-ord, minor fading.', img: 'https://picsum.photos/seed/sb-pl4/400/500', price: 3400, eco: 7, cond: 'Good', st: 'active' },
            { id: 5, title: 'Artisan Earrings', desc: 'Pearl earrings, no scratches.', img: 'https://picsum.photos/seed/sb-pl5/400/500', price: 600, eco: 9, cond: 'Excellent', st: 'sold' },
            { id: 6, title: 'Heritage Dupatta', desc: 'Minor thread wear.', img: 'https://picsum.photos/seed/sb-pl6/400/500', price: 900, eco: 8, cond: 'Good', st: 'active' }
        ],
        ords: [
            { id: 'SB1001', dt: 'Dec 12, 2024', st: 'delivered', tot: 9700, trk: [{ s: 'Ordered', c: true }, { s: 'Processing', c: true }, { s: 'Shipped', c: true }, { s: 'Delivered', c: true }] },
            { id: 'SB1002', dt: 'Jan 5, 2025', st: 'shipped', tot: 4500, trk: [{ s: 'Ordered', c: true }, { s: 'Processing', c: true }, { s: 'Shipped', c: true }, { s: 'Delivered', c: false }] },
            { id: 'SB1003', dt: 'Jan 18, 2025', st: 'processing', tot: 3200, trk: [{ s: 'Ordered', c: true }, { s: 'Processing', c: true }, { s: 'Shipped', c: false }, { s: 'Delivered', c: false }] }
        ],
        dTabs: [{ k: 'orders', l: 'Live Tracker' }, { k: 'wishlist', l: 'Wishlist' }, { k: 'tryons', l: 'Try-Ons' }, { k: 'preloved', l: 'Pre-Loved' }],

        // Safe Init Function
               init() { 
            try {
                // User Login Data
                const userMeta = document.querySelector('meta[name="user-data"]');
                if (userMeta) {
                    const userData = userMeta.getAttribute('content');
                    if (userData && userData !== 'null' && userData !== '') {
                        const parsed = JSON.parse(userData);
                        if (parsed && typeof parsed === 'object') {
                            this.usr = parsed;
                        }
                    }
                }

                // Database Products Data
                const productsMeta = document.querySelector('meta[name="db-products"]');
                if (productsMeta) {
                    const dbProductsData = productsMeta.getAttribute('content');
                    if (dbProductsData && dbProductsData !== 'null' && dbProductsData !== '[]') {
                        const dbProducts = JSON.parse(dbProductsData);
                        if (dbProducts && dbProducts.length > 0) {
                            // Agar database mein products hain, toh static list hata kar DB wale daal do
                            this.prods = dbProducts.map(p => ({
                                id: p.id,
                                title: p.title,
                                desc: p.desc || '',
                                price: p.price,
                                eco: p.eco || 8,
                                cat: p.cat,
                                vid: 1, // default
                                stch: ['standard'], // default
                                image: p.image,
                                imgs: [p.image]
                            }));
                        }
                    }
                }
            } catch (e) {
                console.error('Data parse error:', e);
            }
            this.reveal(); 
            this.pCanvas(); 
            window.addEventListener('scroll', () => this.reveal()) 
        },
        
        fmt(n) { return 'Rs ' + n.toLocaleString('en-IN') },
        gProd(id) { return this.prods.find(p => p.id === id) },
        gVen(id) { return this.vens.find(v => v.id === id) },
        pStch(s) { const m = { standard: { tp: 'standard', pr: 0 }, custom: { tp: 'custom', pr: 500 }, premium: { tp: 'premium', pr: 1500 } }; return s.map(k => m[k] || m.standard) },
        get calcP() { return this.sProd ? this.sProd.price + this.stA : 0 },
        get ctTot() { return this.ct.reduce((s, i) => s + i.tp * i.qty, 0) },
        get fProds() { let r = [...this.prods]; if (this.flt.cat !== 'all') r = r.filter(p => p.cat === this.flt.cat); if (this.flt.eco > 0) r = r.filter(p => p.eco >= this.flt.eco); if (this.flt.srt === 'pl') r.sort((a, b) => a.price - b.price); if (this.flt.srt === 'ph') r.sort((a, b) => b.price - a.price); if (this.flt.srt === 'eco') r.sort((a, b) => b.eco - a.eco); return r },
        get mmTot() { return (this.mmTop ? this.mmTop.price : 0) + (this.mmBot ? this.mmBot.price : 0) + (this.mmAcc ? this.mmAcc.price : 0) },
        get mmEco() { const n = [this.mmTop, this.mmBot, this.mmAcc].filter(Boolean).length; return n ? Math.round([this.mmTop, this.mmBot, this.mmAcc].filter(Boolean).reduce((s, p) => s + p.eco, 0) / n) : 0 },

        vProd(p) { this.sProd = p; this.selSz = 'M'; this.selSt = 'standard'; this.stA = 0; this.pg = 'prod'; window.scrollTo(0, 0) },
        inWL(id) { return this.wl.some(w => w.id === id) },
        togWL(p) { if (this.inWL(p.id)) { this.wl = this.wl.filter(w => w.id !== p.id); this.addToast('Removed from wishlist', 'info') } else { this.wl.push(p); this.addToast('Added to wishlist', 'success') } },
        qAdd(p) { const ck = p.id + '-' + this.selSz + '-' + this.selSt; const ex = this.ct.find(c => c.ck === ck); if (ex) { ex.qty++ } else { this.ct.push({ ck: ck, id: p.id, title: p.title, image: p.image, size: this.selSz, stitch: this.selSt, tp: p.price + (this.selSt === 'custom' ? 500 : this.selSt === 'premium' ? 1500 : 0), qty: 1 }) } this.addToast(p.title + ' added to cart', 'success') },
        addCt(p) { if (!this.selSz) { this.addToast('Select a size', 'error'); return } this.qAdd(p); this.sCart = true },
        ctQty(i, d) { i.qty = Math.max(1, i.qty + d) },
        rmCt(i) { this.ct = this.ct.filter(c => c.ck !== i.ck); this.addToast('Item removed', 'info') },
        
        checkout() { 
            // Check if user is logged in (not just Guest)
            if (!this.usr || !this.usr.email || this.usr.name === 'Guest') {
                this.addToast('Please login to place order', 'error');
                window.location.href = '/login'; 
                return;
            }

            // Check if form is filled
            if (!this.checkoutForm.name || !this.checkoutForm.phone || !this.checkoutForm.address) {
                this.addToast('Please fill all shipping details', 'error');
                return;
            }
            
            fetch('/place-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items: this.ct,
                    total: this.ctTot,
                    details: this.checkoutForm
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    this.addToast('Order placed successfully!', 'success');
                    this.ct = []; 
                    this.checkoutForm = { name: '', phone: '', address: '' };
                    this.sCart = false; 
                } else {
                    this.addToast('Error placing order', 'error');
                }
            })
            .catch(error => {
                this.addToast('Network error. Please try again.', 'error');
            });
        },

        mmAddAll() { [this.mmTop, this.mmBot, this.mmAcc].filter(Boolean).forEach(p => this.qAdd(p)); this.addToast('Outfit added to cart!', 'success'); this.sCart = true },

        emlSI() { if (!this.af.email || !this.af.pw) { this.addToast('Fill all fields', 'error'); return } this.usr = { name: this.af.name || this.af.email.split('@')[0], email: this.af.email }; this.sAuth = false; this.addToast('Welcome, ' + this.usr.name + '!', 'success'); this.pg = 'dash'; this.af = { name: '', email: '', pw: '' } },
        googSI() { this.usr = { name: 'Fashion Lover', email: 'user@gmail.com' }; this.sAuth = false; this.addToast('Signed in with Google!', 'success'); this.pg = 'dash' },

        predSz() { const h = this.szF.h || 165, w = this.szF.w || 55, b = this.szF.b || 88, wa = this.szF.wa || 72; const bmi = w / ((h / 100) * (h / 100)); let sz = 'M', reason = ''; if (bmi < 18.5) { sz = 'S'; reason = 'BMI ' + bmi.toFixed(1) + ' → Size S for comfort.' } else if (bmi < 25) { sz = 'M'; reason = 'BMI ' + bmi.toFixed(1) + ' → Size M, perfect balance.' } else if (bmi < 30) { sz = 'L'; reason = 'BMI ' + bmi.toFixed(1) + ' → Size L for ease.' } else { sz = 'XL'; reason = 'BMI ' + bmi.toFixed(1) + ' → Size XL, maximum comfort.' } if (b > 92 && sz === 'S') sz = 'M'; if (wa < 68 && sz === 'L') sz = 'M'; this.pSz = sz; this.szR = reason; this.addToast('Size predicted!', 'success') },

        hUp(e) { const f = e.target.files[0]; if (f) this.hFile(f) },
        hDrop(e) { const f = e.dataTransfer.files[0]; if (f && f.type.startsWith('image/')) this.hFile(f) },
        hFile(f) { const r = new FileReader(); r.onload = (e) => { this.trSlf = e.target.result }; r.readAsDataURL(f) },
        genTry() { if (!this.trSlf || !this.trPid) return; this.trProc = true; setTimeout(() => { this.trRes = this.prods.find(p => p.id === this.trPid)?.image || ''; this.trProc = false; this.addToast('AR try-on generated!', 'success') }, 2500) },
        svTr() { if (!this.trRes) return; const p = this.gProd(this.trPid); this.trGal.unshift({ id: Date.now(), in: this.trSlf, out: this.trRes, pt: p?.title || 'Unknown', dt: new Date().toLocaleDateString('en-IN', { month: 'short', day: 'numeric' }) }); this.addToast('Saved to gallery!', 'success') },

        sndC(msg) { if (!msg || !msg.trim()) return; this.cMs.push({ f: 'user', t: msg.trim() }); this.cIn = ''; setTimeout(() => { const q = msg.toLowerCase(); let r = ''; if (q.includes('party') || q.includes('festive')) r = 'Golden Ensemble Set + Pearl Drop Earrings — stunning & sustainable!'; else if (q.includes('summer') || q.includes('hot')) r = 'Jasmine White Kurta (linen) or Lavender Dream Dress (Tencel) — both eco 9+!'; else if (q.includes('kurta')) r = 'Rose Petal Kurta for festive, Jasmine White for daily, Terracotta for heritage!'; else if (q.includes('eco') || q.includes('sustainable')) r = 'Check our Eco-Meter page! Jasmine White Kurta scores 10/10 — zero chemical dyes!'; else if (q.includes('size') || q.includes('fit')) r = 'Use our AI Size Predictor — enter measurements for personalized recommendation!'; else if (q.includes('saree')) r = 'Midnight Silk, Peacock Collection, Celestial Night — all heirloom quality!'; else if (q.includes('price') || q.includes('budget')) r = 'Under Rs 3000: Jasmine Kurta (2800), Pearl Earrings (1200), Silk Dupatta (1800).'; else if (q.includes('vendor') || q.includes('seller')) r = 'Visit our Multi-Vendor Space to discover verified artisan sellers!'; else if (q.includes('mix') || q.includes('match') || q.includes('combine')) r = 'Try our Mix-and-Match Closet — select top, bottom, accessory to create outfits!'; else if (q.includes('pre-loved') || q.includes('resell')) r = 'Pre-Loved Hub: quality-checked items at 40-60% off!'; else r = 'Great question! Ask about styles, fabrics, occasions, sustainability, or try Mix-and-Match!'; this.cMs.push({ f: 'bot', t: r }); const el = document.getElementById('cMsg'); if (el) el.scrollTop = el.scrollHeight }, 800) },

        addToast(msg, tp) { const id = ++this.tId; this.tst.push({ id, msg, tp }); setTimeout(() => this.rmT(id), 4000) },
        rmT(id) { this.tst = this.tst.filter(t => t.id !== id) },
        reveal() { document.querySelectorAll('.rev').forEach(el => { const r = el.getBoundingClientRect(); if (r.top < window.innerHeight - 80) el.classList.add('vis') }) },
        pCanvas() { const c = document.getElementById('pC'); if (!c) return; const ctx = c.getContext('2d'); c.width = window.innerWidth; c.height = window.innerHeight; const ps = []; for (let i = 0; i < 35; i++) { ps.push({ x: Math.random() * c.width, y: Math.random() * c.height, s: Math.random() * 4 + 2, v: Math.random() * 0.5 + 0.2, o: Math.random() * 0.15 + 0.05 }) } function draw() { ctx.clearRect(0, 0, c.width, c.height); ps.forEach(p => { ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.v * p.x * 0.01); ctx.globalAlpha = p.o; const g = ctx.createRadialGradient(0, 0, 0, 0, 0, p.s); g.addColorStop(0, 'rgba(201,160,220,1)'); g.addColorStop(0.5, 'rgba(232,197,208,0.5)'); g.addColorStop(1, 'rgba(155,114,207,0)'); ctx.fillStyle = g; ctx.beginPath(); ctx.moveTo(0, -p.s * 2); ctx.bezierCurveTo(p.s, -p.s, p.s, p.s, 0, p.s * 2); ctx.bezierCurveTo(-p.s, p.s, -p.s, -p.s, 0, -p.s * 2); ctx.fill(); ctx.restore(); p.y -= p.v; p.x += Math.sin(p.y * 0.01) * 0.5; if (p.y < -20) { p.y = c.height + 20; p.x = Math.random() * c.width } }); requestAnimationFrame(draw) } draw(); window.addEventListener('resize', () => { c.width = window.innerWidth; c.height = window.innerHeight }) }
    }
}

window.sb = sb;