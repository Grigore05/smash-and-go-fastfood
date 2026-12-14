import io

path = "resources/js/Pages/Menu/Index.vue"
with io.open(path, "r", encoding="utf-8") as f:
    s = f.read()

old = """                <!-- Auth links -->
                <div class="flex items-center gap-2 text-xs font-semibold sm:text-sm">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-full border border-stone-200 bg-white px-3.5 py-2 text-stone-800 shadow-sm transition hover:bg-stone-50"
                    >
                        {{ $page.props.auth.user.name }}
                    </Link>
                    <template v-else>"""

new = """                <!-- Auth links -->
                <div class="flex items-center gap-2 text-xs font-semibold sm:text-sm">
                    <template v-if="$page.props.auth.user">
                        <Link
                            v-if="$page.props.auth.user.role === 'admin' || $page.props.auth.user.role === 'kitchen'"
                            :href="route('admin.orders.index')"
                            class="hidden rounded-full border border-stone-200 bg-white px-3.5 py-2 text-stone-800 shadow-sm transition hover:bg-stone-50 sm:inline-flex"
                        >
                            Panou comenzi
                        </Link>
                        <Link
                            :href="route('profile.edit')"
                            class="rounded-full border border-stone-200 bg-white px-3.5 py-2 text-stone-800 shadow-sm transition hover:bg-stone-50"
                        >
                            {{ $page.props.auth.user.name }}
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="rounded-full px-3 py-2 text-stone-500 transition hover:bg-red-50 hover:text-red-600"
                        >
                            Ieși
                        </Link>
                    </template>
                    <template v-else>"""

if old not in s:
    raise SystemExit("OLD BLOCK NOT FOUND")

s = s.replace(old, new, 1)

with io.open(path, "w", encoding="utf-8") as f:
    f.write(s)

print("OK")
