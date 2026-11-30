<script setup>
import Componente_Marca_Blockfinity from '../Componentes/Componente_Marca_Blockfinity.vue';
import Componente_Icono from '../Componentes/Componente_Icono.vue';
import Componente_Ilustracion_Red from '../Componentes/Componente_Ilustracion_Red.vue';

/*
 * Pantallas de acceso (ingresar, registrarse, recuperar contraseña). A la izquierda, la identidad de la herramienta:
 * el nombre "Hub Cliente Institucional", el logo de Blockfinity Advisors en grande y qué es el portal.
 * En el registro, además, la institución que invita (Nombre_Institucion y su logo).
 */
defineProps({
    Nombre_Institucion: { type: String, default: null },
    Url_Logo_Institucion: { type: String, default: null },
});

const Beneficios = [
    { Icono: 'capas', Texto: 'Ecosistema Blockfinity' },
    { Icono: 'reproducir', Texto: 'Formación y webinars' },
    { Icono: 'grafico', Texto: 'Research' },
    { Icono: 'credencial', Texto: 'Credencial verificable' },
];
</script>

<template>
    <div :class="$style.wrap">
        <section :class="$style.hero" aria-label="Hub Cliente Institucional de Blockfinity Advisors">
            <span :class="[$style.orb, $style.orbA]" aria-hidden="true" />
            <span :class="[$style.orb, $style.orbB]" aria-hidden="true" />
            <span :class="$style.arte"><Componente_Ilustracion_Red :Tamano="320" /></span>

            <div v-if="Nombre_Institucion" :class="$style.institucion">
                <span v-if="Url_Logo_Institucion" :class="$style.logoInstitucion"><img :src="Url_Logo_Institucion" alt=""></span>
                <span :class="$style.institucionTexto"><small>Portal para</small><strong>{{ Nombre_Institucion }}</strong></span>
            </div>
            <span v-else aria-hidden="true" />

            <div :class="$style.identidad" class="animar-entrada">
                <h1 :class="$style.nombre"><span>Hub</span> Cliente Institucional</h1>
                <Componente_Marca_Blockfinity Grande />
                <p :class="$style.explicacion">
                    El espacio de su institución con Blockfinity Advisors: productos del ecosistema, formación para su equipo,
                    reportes de Research y su credencial verificable, en un solo lugar.
                </p>
            </div>

            <ul :class="$style.points" class="escalonado">
                <li v-for="Beneficio in Beneficios" :key="Beneficio.Texto">
                    <Componente_Icono :Nombre="Beneficio.Icono" :Tamano="16" /><span>{{ Beneficio.Texto }}</span>
                </li>
            </ul>
        </section>
        <section :class="$style.panel">
            <div :class="$style.box" class="animar-entrada"><slot /></div>
        </section>
    </div>
</template>

<style module>
.wrap { min-height: 100vh; display: flex; flex-wrap: wrap; background: var(--bg); }
.hero {
  position: relative; overflow: hidden; flex: 1 1 520px; min-width: 0; background: var(--gradient-hero); color: #fff; padding: 44px 56px;
  display: flex; flex-direction: column; justify-content: space-between; gap: 36px;
}
.orb { position: absolute; border-radius: 50%; filter: blur(2px); pointer-events: none; animation: flotar 9s ease-in-out infinite; }
.orbA { width: 420px; height: 420px; right: -140px; top: -120px; background: radial-gradient(circle at 30% 30%, rgba(90, 169, 230, 0.45), transparent 70%); }
.orbB { width: 300px; height: 300px; left: -100px; bottom: -80px; background: radial-gradient(circle at 60% 40%, rgba(59, 91, 140, 0.7), transparent 70%); animation-delay: -4s; }
.arte { position: absolute; right: -60px; top: 24px; opacity: 0.32; pointer-events: none; }

.institucion { position: relative; z-index: 1; align-self: flex-start; display: flex; align-items: center; gap: 12px; padding: 8px 14px 8px 8px; border-radius: 16px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14); }
.logoInstitucion { display: inline-flex; padding: 6px 10px; border-radius: 10px; background: #fff; }
.logoInstitucion img { display: block; max-height: 30px; max-width: 120px; object-fit: contain; }
.institucionTexto { display: flex; flex-direction: column; line-height: 1.2; }
.institucionTexto small { font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--side-label); }
.institucionTexto strong { font-size: 15px; }

/* Jerarquía: 1) nombre de la herramienta, 2) marca Blockfinity Advisors, 3) explicación breve */
.identidad { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 22px; max-width: 560px; }
.nombre { font-size: 54px; line-height: 1.02; font-weight: 800; letter-spacing: -0.02em; text-transform: uppercase; color: #fff; }
.nombre span { display: block; font-size: 0.5em; letter-spacing: 0.32em; color: var(--sky-400); margin-bottom: 6px; }
.explicacion { font-size: 14px; line-height: 1.6; color: var(--side-text); max-width: 460px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, 0.14); }

.points { position: relative; z-index: 1; list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px; }
.points li {
  display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;
  background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.12); color: #DDE6F2;
}
.panel { flex: 1 1 460px; min-width: 0; padding: 48px 24px; display: flex; align-items: center; justify-content: center; }
.box { width: 100%; max-width: 420px; display: flex; flex-direction: column; gap: 24px; }
@media (max-width: 1100px) { .nombre { font-size: 44px; } }
@media (max-width: 700px) {
  .hero { padding: 28px 20px; gap: 22px; }
  .nombre { font-size: 32px; }
  .identidad { gap: 16px; }
  .explicacion { font-size: 13px; padding-top: 14px; }
  .points { display: none; }
  .arte { opacity: 0.18; right: -140px; }
}
</style>
