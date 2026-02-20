<div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                PKH
            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_pkh == 1 ? "Ada" : "Tidak Ada" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                PBNT

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_pbnt ==1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                PBI APBN

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_pbi_apbn == 1 ? "Ada" : "Tidak Ada" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                PBI APBD

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_pbi_apbd == 1 ? "Ada" : "Tidak Ada" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                BLT

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_blt == 1 ? "Ada" : "Tidak Ada" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Lansia

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_lansia == 1 ? "Ada" : "Tidak Ada" }}


            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Anak Terlantar

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_anakterlantar == 1 ? "Ada" : "Tidak Ada" }}


            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Gepeng

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_gepeng == 1 ? "Ada" : "Tidak Ada" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                RTLH

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_rtlh == 1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Kemiskinan Ekstrim

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_kemiskinan_ekstrim == 1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Inflansi

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_inflansi == 1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Disabilitas

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_disabilitas == 1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
        <tr class="border-b">
            <td class="py-6 px-3 font-bold">
                Alat Bantu Disabilitas

            </td>
            <td class="py-6 px-3">
                {{ $assistance->p_alatbantudisabilitas == 1 ? "Ada" : "Tidak Ada" }}
            </td>
        </tr>
    </table>
</div>