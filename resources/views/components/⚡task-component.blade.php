<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use App\Models\Task;
use App\Models\User;
use App\Mail\SharedTask;


new class extends Component {
    public $user;
    public $users = [];
    public $tasks = [];
    public $editingTask;
    public $title;
    public $user_id;
    public $text;
    public $modal = false;
    public $sharedModal = false;
    public $task_id;
    public $permission;

    public function mount()
    {
        $this->user = Auth::user();
        $this->getTasks();
        $this->users = User::where('id','!=',Auth::user()->id)->get();
    }

   public function getTasks()
    {
        $this->tasks = $this->user->tasks;
        $sharedTask = $this->user->sharedTasks;
        $this->tasks = $sharedTask->merge($this->tasks);
        //dump($sharedTask);
        
    }

    public function openCreateOrUpdateModal(?Task $task = null)
    {
        $this->modal = true;
        if ($task) {
            $this->editingTask = $task;
            $this->title = $task->title;
            $this->text = $task->text;
        }
    }

    public function closeCreateOrUpdateModal()
    {

        $this->clearFields();
        $this->modal = false;
    }

    public function deleteTask($taskid){
        Task::destroy($taskid);
        $this->getTasks();
    }

    public function createOrUpdateTask()
    {
        if (isset($this->editingTask->id)) {
            $this->editingTask->update([
                'title' => $this->title,
                'text' => $this->text
            ]);
        } else {
            Task::create([
                'title' => $this->title,
                'text' => $this->text,
                'user_id' => Auth::user()->id,
            ]);
        }
        $this->closeCreateOrUpdateModal();
        $this->clearFields();
        $this->getTasks();
    }

    public function clearFields()
    {
        $this->title = null;
        $this->text = null;
        $this->user_id = null;
        $this->editingTask = null;
    }
    
    public function closeShareModal()
    {
        $this->sharedModal = false;
    }

    public function openShareModal(?Task $task = null)
    {
        $this->editingTask = $task;
        $this->sharedModal = true;
        $this->task_id = $task->id;
        
    }


    public function shareTask()
    {
        //dump( User::find($this->user_id)->sharedTasks());
        $user=User::find($this->user_id);
        User::find($this->user_id)->sharedTasks()->attach($this->task_id, ['permission' => $this->permission]);

        Mail::to($user->email)->send(new sharedTask($this->editingTask,$user));
        $this->clearFields();
        $this->closeShareModal();
    }
};
?>

<div>
    <div
        class='flex min-h-screen flex-col items-center justify-center from-white-200 via-white-300 to-white-500 bg-gradient-to-br'>
        <button class="bg-purple-800 text-white px-4 py-2 rounded-md hover:bg-purple-700 mt-6"
            wire:click="openCreateOrUpdateModal">
            Nueva tarea
        </button>

        <div class="mt-2 flex items-start justify-center">
            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="py-3 px-6">Título</th>
                                <th scope="col" class="py-3 px-6">Descripción</th>
                                <th scope="col" class="py-3 px-6"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="py-4 px-6">{{ $task->title }}</td>
                                    <td class="py-4 px-6">{{ $task->text }}</td>
                                    <td class="py-4 px-6">
                                        <button
                                            class="bg-yellow-600 hover:bg-yellow-500 text-white px-4 py-2 rounded-md"
                                            wire:click='openCreateOrUpdateModal({{ $task }})'>Editar</button>
                                        <button
                                        
                                          class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded-md"
                                        wire:click="deleteTask({{ $task->id }})"
                                        >
                                        Borrar
                                        </button>
                                        <button
                                            class="bg-orange-600 hover:bg-orange-500 text-white px-4 py-2 rounded-md"
                                            wire:click='openShareModal({{ $task }})'>Compartir
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
    @if ($modal)
        <div class="fixed left-0 top-0 flex h-full w-full items-center justify-center bg-black bg-opacity-50 py-10">
            <div class="max-h-full w-full max-w-xl overflow-y-auto sm:rounded-2xl bg-white">
                <div class="w-full">
                    <div class="m-8 my-20 max-w-[400px] mx-auto">
                        <div class="mb-8">
                            <h1 class="mb-4 text-3xl font-extrabold">
                                {{ isset($this->title) ? 'Actualizar ' : 'Crear nueva ' }}tarea</h1>
                            <form>
                                <div class="space-y-4">
                                    <div>
                                        <label for="title"
                                            class="block text-sm font-medium text-gray-700">Título</label>
                                        <input type="text" wire:model="title" name="title" id="title"
                                            autocomplete="title"
                                            class="mt-1 h-8 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div>
                                        <label for="description"
                                            class="block text-sm font-medium text-gray-700">Descripción</label>
                                        <textarea type="text" wire:model="text" name="text" id="text" rows="3"
                                            class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="space-y-4">
                            <button class="p-3 bg-black rounded-full text-white w-full font-semibold"
                                wire:click="createOrUpdateTask">
                                {{ isset($this->title) ? 'Actualizar ' : 'Crear ' }}tarea
                            </button>
                            <button class="p-3 bg-white border rounded-full w-full font-semibold"
                                wire:click="closeCreateOrUpdateModal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

        
    @if ($sharedModal)
        <div class="fixed left-0 top-0 flex h-full w-full items-center justify-center bg-black bg-opacity-50 py-10">
            <div class="max-h-full w-full max-w-xl overflow-y-auto sm:rounded-2xl bg-white">
                <div class="w-full">
                    <div class="m-8 my-20 max-w-[400px] mx-auto">
                        <div class="mb-8">
                            <h1 class="mb-4 text-3xl font-extrabold">
                                Compartir tarea</h1>
                            <form>
                                <div class="space-y-4">
                                    <div>
                                        <label for="title"
                                            class="block text-sm font-medium text-gray-700">Usuario a compartir</label>
                                        <select wire:model="user_id" >
                                            <option value="">Seleccionar un usuario</option>
                                            @foreach ($users as $user)
                                                {{ $user }}
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="description"
                                            class="block text-sm font-medium text-gray-700">Permisos</label>
                                        <select wire:model="permission">
                                            <option value="">Seleccionar un permiso</option>
                                            <option value="view">Lectura</option>
                                            <option value="edit">Escritura</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="space-y-4">
                            <button class="p-3 bg-black rounded-full text-white w-full font-semibold"
                                wire:click="shareTask">
                                Compartir tarea
                            </button>
                            <button class="p-3 bg-white border rounded-full w-full font-semibold"
                                wire:click="closeShareModal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif



</div>
