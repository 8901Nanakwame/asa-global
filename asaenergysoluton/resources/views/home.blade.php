


<x-layouts.app :title="__('Dashboard')">
P
    <div class="text-2xl bg-amber-700">
        
    </div>
    <nav class="bg-black text-white px-10 py-4 flex justify-between items-center">
        <div class="text-2xl font-bold">Pandawa™</div>

        <ul class="flex space-x-10">
            <!-- Platform Menu -->
            <li class="relative group cursor-pointer">
                <div class="flex items-center space-x-1">
                    <span>Platform</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <!-- Dropdown -->
                <div
                    class="absolute left-0 top-full mt-4 w-[600px] bg-neutral-900 text-neutral-300 p-6 rounded-xl shadow-xl
                       opacity-0 scale-95 invisible group-hover:opacity-100 group-hover:scale-100 group-hover:visible
                       transition-all duration-300">

                    <div class="text-xs tracking-wide text-orange-400 mb-3">AI POWERED</div>

                    <div class="grid grid-cols-2 gap-6">

                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">AI Content Generator</div>
                                    <div class="text-sm text-neutral-400">Publish-ready in minutes</div>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">Ad Copy Creator</div>
                                    <div class="text-sm text-neutral-400">Write ads that convert</div>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">Tone Control</div>
                                    <div class="text-sm text-neutral-400">Voice that fits</div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">Team Collaboration</div>
                                    <div class="text-sm text-neutral-400">Create together, seamlessly</div>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">Smart Autosave</div>
                                    <div class="text-sm text-neutral-400">Your work, always safe</div>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="p-2 bg-neutral-800 rounded-lg"></div>
                                <div>
                                    <div class="font-semibold">Keyboard Shortcuts</div>
                                    <div class="text-sm text-neutral-400">Write faster with pro controls</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </li>

            <!-- Other links -->
            <li class="cursor-pointer">Company</li>
            <li class="cursor-pointer">Resources</li>
            <li class="cursor-pointer">Affiliates</li>
            <li class="cursor-pointer">Pricing</li>
        </ul>

        <button class="px-5 py-2 bg-neutral-800 rounded-full hover:bg-neutral-700">
            Get a demo
        </button>
    </nav>
</x-layouts.app>

