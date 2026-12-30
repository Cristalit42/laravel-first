<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();

        return view('clients.index', compact('clients'));
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(ClientRequest $request)
    {
        $client = Client::create($request->validated());

        return redirect('/clients/' . $client->id)->with('success', 'Клиент успешно добавлен');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {

        $client->update($request->validated());

        return redirect('/clients/' . $client->id)->with('success', 'Клиент обновлен');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect('/clients')->with('success', 'Клиент удален');
    }
}
