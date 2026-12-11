<button type="button" class="o-iconbtn"
        x-data="{ dark: document.documentElement.dataset.theme === 'dark' }"
        @click="dark = !dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; try { localStorage.setItem('orrika-theme', dark ? 'dark' : 'light') } catch (e) {}"
        :aria-label="dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
        :title="dark ? 'Mode terang' : 'Mode gelap'">
    <span x-show="!dark"><x-icon name="moon" /></span>
    <span x-show="dark" x-cloak><x-icon name="sun" /></span>
</button>
