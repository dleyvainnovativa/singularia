<div class="social" aria-label="Redes sociales">
    @if(setting('instagram_url'))
        <a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
    @endif
    @if(setting('facebook_url'))
        <a href="{{ setting('facebook_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
    @endif
    @if(setting('wa_number'))
        <a href="{{ wa_link('¡Hola, Singularia! Me gustaría conocer más sobre sus piezas.') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
    @endif
</div>
