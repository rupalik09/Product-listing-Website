<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">  
                <table>
                    <tr>
                    <th>College code</th>
                    <th>name</th>
                    <th>telephone no</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Department</th>
                    <th>Establish Date</th>
                    </tr>
                @foreach($colleges as $college)
                <tr>
                    <td>{{$college->code}}</td>
                    <td>{{$college->name}}</td>
                    <td>{{$college->telephone}}</td>
                    <td>{{$college->email}}</td>
                    <td>{{$college->location}}</td>
                    <td>{{$college->department}}</td>
                    <td>{{$college->establish_d}}</td>
                    <td><br><a href="{{route('college.edit',$college->id)}}" class="btn btn-success">Edit</a></td>
                </tr>
                @endforeach    
                </table>
                
        </div>
        </div>
        <a href="{{route('college.create')}}" >Go to home page</a>
    </div>
</x-app-layout>    
    