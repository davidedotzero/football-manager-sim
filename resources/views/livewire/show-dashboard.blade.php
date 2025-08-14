<div>
    @if ($team)
        <div class="p-6 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="max-w-xl">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ $team->name }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ $team->city }}
                </p>
            </div>
            <button wire:click="playGame" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-75">
                    Play Game
            </button>
        </div>

    @if ($gameResult)
    <div class="mt-6 p-6 bg-gray-100 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 shadow sm:rounded-lg">
        <h3 class="text-xl font-bold text-center dark:text-white">Final Score</h3>
        <p class="text-4xl font-bold text-center mt-2 dark:text-white">
            {{ $gameResult['final_score'] }}
        </p>
        <p class="text-lg text-center mt-2 font-semibold {{ $gameResult['winner']->id === $team->id ? 'text-green-500' : 'text-red-500' }}">
            {{ $gameResult['winner']->id === $team->id ? 'YOU WON!' : 'YOU LOST' }}
        </p>

        <div class="mt-6 space-y-4">
            @foreach ($gameResult['play_log'] as $quarter => $plays)
                <div>
                    <h4 class="font-bold text-gray-800 dark:text-gray-200 border-b border-gray-300 dark:border-gray-600 pb-1 mb-2">{{ $quarter }}</h4>
                    <ul class="list-disc list-inside space-y-1 text-sm text-gray-600 dark:text-gray-400">
                        @foreach ($plays as $play)
                            <li>{{ $play }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    @endif

        <div class="mt-6 p-6 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Player Roster</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Position</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Strength</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Speed</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($players as $player)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ $player->first_name }} {{ $player->last_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $player->position }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $player->strength }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $player->speed }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-400">
                                    No players found on this team.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="p-6 text-gray-900 dark:text-gray-100">
            You do not have a team yet.
        </div>
    @endif
</div>