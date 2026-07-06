<footer class="premium-footer">

    <div class="footer-inner">

        <!-- BRAND -->

        <div>

            <img src="{{ url('/images/main-logo.png') }}"
                 class="footer-logo">

            <p class="footer-desc">

                Premium bedsheets crafted for luxury comfort.
                Elevate your bedroom experience with Lavisha Loom.

            </p>

            <!-- SOCIAL -->

            <div class="footer-social-wrap">

                <a href="https://www.facebook.com/share/1DoPfnrFR3/?mibextid=wwXIfr"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-social">

                    <i class="fab fa-facebook-f"></i>

                </a>

                <a href="https://www.instagram.com/lavishaloom?igsh=bm9jYjdkcjZ5OHFj&utm_source=qr"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-social">

                    <i class="fab fa-instagram"></i>

                </a>

                <a href="https://www.pinterest.com/lavishaloom"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-social">

                    <i class="fab fa-pinterest-p"></i>

                </a>

            </div>

        </div>

        <!-- QUICK LINKS -->

        <div>

            <h4 class="footer-title">
                Quick Links
            </h4>

            <a href="{{ route('home') }}"
               class="footer-link">

                Home

            </a>

            <a href="{{ route('blogs.index') }}"
               class="footer-link">

                Blogs

            </a>

            <a href="#"
               class="footer-link">

                Shop

            </a>

            <a href="{{ route('cart.index') }}"
               class="footer-link">

                Cart

            </a>

            <a href="{{ route('wishlist.index') }}"
               class="footer-link">

                Wishlist

            </a>

        </div>

        <!-- POLICIES -->

        <div>

            <h4 class="footer-title">
                Policies
            </h4>

            <!-- RETURN POLICY -->

            <a href="{{ route('policies.return') }}"
               class="footer-link">

                Return Policy

            </a>

            <!-- SHIPPING POLICY -->

            <a href="{{ route('policies.shipping') }}"
               class="footer-link">

                Shipping Policy

            </a>

            <a href="{{ route('policies.privacy') }}"
               class="footer-link">

                Privacy Policy

            </a>

            <a href="{{ route('policies.terms') }}"
               class="footer-link">

                Terms & Conditions

            </a>

        </div>

        <!-- CONTACT -->

        <div>

            <h4 class="footer-title">
                Contact
            </h4>

            <p class="footer-contact">
                📍 Punjab, India
            </p>

            <p class="footer-contact">
                📞 +91-XXXXXXXXXX
            </p>

            <p class="footer-contact">
                ✉ support@lavishaloom.com
            </p>

            <!-- NEWSLETTER -->

            <div class="footer-newsletter">

                <input type="email"
                       placeholder="Enter email">

                <button>
                    Subscribe
                </button>

            </div>

        </div>

    </div>

    <!-- BOTTOM -->

    <div class="footer-bottom">

        <div class="footer-bottom-inner">

            <!-- COPYRIGHT -->

            <div class="footer-copy">

                © {{ date('Y') }} Lavisha Loom.
                All rights reserved.

            </div>

            <!-- PAYMENT -->

            <div class="footer-payment">

                <span class="payment-text">

                    We accept all payment methods

                </span>

                <img src="https://cdn-icons-png.flaticon.com/512/6124/6124998.png"
                     class="payment-icon">

                <img src="https://cdn-icons-png.flaticon.com/512/825/825454.png"
                     class="payment-icon">

                <img src="https://cdn-icons-png.flaticon.com/512/179/179457.png"
                     class="payment-icon">

                <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png"
                     class="payment-icon">

            </div>

        </div>

    </div>

</footer>

<style>

/* ================= EXISTING FOOTER CSS SAME ================= */

.premium-footer{
width:100vw;
margin-left:calc(-50vw + 50%);
background:
linear-gradient(
135deg,
#050505 0%,
#0c0c0c 45%,
#121212 100%
);
color:#fff;
padding:75px 0 28px;
margin-top:80px;
border-top:1px solid rgba(255,255,255,0.05);
overflow:hidden;
}

.footer-inner{
width:100%;
padding:0 70px;
display:grid;
grid-template-columns:1.3fr 0.8fr 0.8fr 1fr;
gap:70px;
align-items:flex-start;
}

.footer-logo{
height:90px;
object-fit:contain;
margin-bottom:20px;
}

.footer-desc{
color:#bdbdbd;
line-height:1.9;
font-size:15px;
max-width:320px;
}

.footer-title{
font-size:34px;
font-weight:700;
margin-bottom:30px;
color:#fff;
}

.footer-link{
display:block;
color:#bdbdbd;
text-decoration:none;
margin-bottom:18px;
font-size:16px;
transition:0.3s;
cursor:pointer;
}

.footer-link:hover{
color:#fff !important;
transform:translateX(5px);
}

.footer-contact{
color:#bdbdbd;
margin-bottom:16px;
font-size:15px;
}

.footer-social-wrap{
display:flex;
gap:16px;
margin-top:25px;
}

.footer-social{
width:50px;
height:50px;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
background:rgba(255,255,255,0.08);
color:#fff;
font-size:18px;
text-decoration:none;
transition:0.3s;
}

.footer-social:hover{
background:#e63946;
transform:translateY(-4px);
}

.footer-newsletter{
display:flex;
overflow:hidden;
border-radius:14px;
background:#fff;
margin-top:22px;
}

.footer-newsletter input{
flex:1;
border:none;
outline:none;
padding:16px 18px;
font-size:14px;
}

.footer-newsletter button{
border:none;
background:#e63946;
color:#fff;
padding:0 26px;
font-weight:600;
transition:0.3s;
cursor:pointer;
}

.footer-newsletter button:hover{
background:#c1121f;
}

.footer-bottom{
margin-top:55px;
padding-top:24px;
border-top:1px solid rgba(255,255,255,0.08);
}

.footer-bottom-inner{
width:100%;
padding:0 70px;
display:flex;
justify-content:space-between;
align-items:center;
gap:20px;
flex-wrap:wrap;
}

.footer-copy{
color:#9f9f9f;
font-size:14px;
}

.footer-payment{
display:flex;
align-items:center;
gap:14px;
flex-wrap:wrap;
}

.payment-text{
color:#d0d0d0;
font-size:14px;
font-weight:500;
margin-right:6px;
}

.payment-icon{
height:34px;
background:#fff;
padding:6px;
border-radius:10px;
transition:0.3s;
}

.payment-icon:hover{
transform:translateY(-3px);
}

/* MOBILE */

@media(max-width:992px){

.footer-inner{
grid-template-columns:1fr 1fr;
gap:50px;
padding:0 35px;
}

.footer-bottom-inner{
padding:0 35px;
}

}

@media(max-width:768px){

.footer-inner{
grid-template-columns:1fr;
padding:0 24px;
gap:45px;
}

.footer-bottom-inner{
padding:0 24px;
flex-direction:column;
align-items:flex-start;
}

.footer-title{
font-size:26px;
}

.footer-logo{
height:75px;
}

.footer-payment{
margin-top:10px;
}


