@extends('layouts.app')

@section('title', 'Contacto - Urdicor')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-title">Contacto</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-top: 3rem;">
            <!-- Información de contacto -->
            <div>
                <h2 style="margin-bottom: 1.5rem;">Urdicor - Pastelería Artesanal</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--color-gray); margin-bottom: 2rem;">
                    Somos una pastelería casera artesanal ubicada en Córdoba, Argentina. Nos especializamos en crear productos dulces con ingredientes de primera calidad y mucho amor.
                </p>

                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="font-size: 1.5rem;">📍</div>
                        <div>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Ubicación</h3>
                            <p style="color: var(--color-gray); margin: 0;">Córdoba Capital, Argentina</p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="font-size: 1.5rem;">📞</div>
                        <div>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Teléfono</h3>
                            <p style="color: var(--color-gray); margin: 0;">{{ config('bakery.contact_phone') }}</p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="font-size: 1.5rem;">✉️</div>
                        <div>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Email</h3>
                            <p style="color: var(--color-gray); margin: 0;">{{ config('bakery.contact_email') }}</p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="font-size: 1.5rem;">🕐</div>
                        <div>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Horarios</h3>
                            <p style="color: var(--color-gray); margin: 0;">Lunes a Sábado: 9:00 - 19:00</p>
                            <p style="color: var(--color-gray); margin: 0;">Domingos: Cerrado</p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="font-size: 1.5rem;">💬</div>
                        <div>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Redes Sociales</h3>
                            <div style="display: flex; gap: 1.5rem; font-size: 1.8rem; margin-top: 0.5rem;">
                                <a href="https://www.instagram.com/dulzurasurdicor/" target="_blank" title="Instagram" style="color: var(--color-primary);"><i class="fa-brands fa-instagram"></i></a>
                                <a href="https://www.facebook.com/UrdiCor/" target="_blank" title="Facebook" style="color: var(--color-primary);"><i class="fa-brands fa-facebook"></i></a>
                                <a href="https://wa.me/{{ config('bakery.whatsapp_number') }}?text=Hola!%20Quisiera%20realizar%20un%20pedido%20o%20consulta.%20Me%20podr%C3%ADas%20dar%20m%C3%A1s%20informaci%C3%B3n?" target="_blank" title="WhatsApp" style="color: var(--color-primary);"><i class="fa-brands fa-whatsapp"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <a href="{{ route('agenda.index') }}" class="btn btn-primary">Hacer un Pedido</a>
                </div>
            </div>

            <!-- Mapa -->
            <div>
                <div style="background: var(--color-light-gray); border-radius: var(--radius-lg); overflow: hidden; height: 500px; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-md);">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d215664.2871194363!2d-64.34405464999999!3d-31.399305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9432985f478f5b69%3A0xb0a24f9a5366b092!2sC%C3%B3rdoba%2C%20Argentina!5e0!3m2!1ses!2sar!4v1234567890123!5m2!1ses!2sar" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- Sección adicional -->
        <div style="margin-top: 4rem; background: var(--color-white); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h2 style="text-align: center; margin-bottom: 1.5rem;">¿Por qué elegirnos?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎂</div>
                    <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Productos Artesanales</h3>
                    <p style="color: var(--color-gray); font-size: 0.95rem;">Elaborados con recetas caseras y ingredientes premium</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">❤️</div>
                    <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Hecho con Amor</h3>
                    <p style="color: var(--color-gray); font-size: 0.95rem;">Cada producto es único y hecho con dedicación</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">⭐</div>
                    <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Calidad Garantizada</h3>
                    <p style="color: var(--color-gray); font-size: 0.95rem;">Compromiso con la excelencia en cada bocado</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
