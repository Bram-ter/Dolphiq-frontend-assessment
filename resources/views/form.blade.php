<x-layouts.app>
    <section class="flex justify-center my-10 mx-5">
        <form id="signupForm" novalidate class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md space-y-5">
        <h2 class="text-2xl font-bold text-center">Contact Formulier</h2>

        <div>
            <label for="fullName" class="font-semibold">Full Name</label>
            <input 
                type="text" 
                id="fullName" 
                name="fullName" 
                required 
                placeholder="Puggy the pug"
                class="mt-1 w-full border rounded-lg p-2"
            />
        </div>

        <div>
            <label for="email" class="font-semibold">Email Address</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                required 
                placeholder="test@test.com"
                class="mt-1 w-full border rounded-lg p-2"
            />
        </div>

        <div>
            <label for="profession" class="font-semibold">Profession</label>
            <select 
                id="profession" 
                name="profession" 
                required
                class="mt-1 w-full border rounded-lg p-2"
            >
                <option value="">-- Select your profession --</option>
                <option>Software Engineer</option>
                <option>Graphic Designer</option>
                <option>Marketing Specialist</option>
                <option>Teacher</option>
                <option>Data Analyst</option>
                <option>Project Manager</option>
                <option>Healthcare Assistant</option>
                <option>Architect</option>
                <option>Consultant</option>
                <option>Electrician</option>
            </select>
        </div>

        <div>
            <label for="phone" class="font-semibold">Telefoonnummer (Nederlandse tel)</label>
            <input 
                type="tel" 
                id="phone" 
                name="phone" 
                required 
                placeholder="e.g. 0612345678"
                pattern="^06\\d{8}$"
                maxlength="10"
                class="mt-1 w-full border rounded-lg p-2"
            />
        </div>

        <div>
            <label for="fileUpload" class="font-semibold">Upload File (CSV or XLSX)</label>
            <input 
                type="file" 
                id="fileUpload" 
                name="fileUpload" 
                required
                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                class="mt-1 w-full border rounded-lg p-2"
            />
        </div>

        <div>
            <label for="motivation" class="font-semibold">Motivatie</label>
            <textarea 
                id="motivation" 
                name="motivation" 
                rows="4" 
                required
                placeholder="Vertel..... kat of hond?"
                class="mt-1 w-full border rounded-lg p-2"
            ></textarea>
        </div>

        <button type="submit" class="w-full bg-[#328197] text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">Submit</button>
    </form>
</section>
</x-layouts.app>
