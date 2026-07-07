import google.generativeai as genai
from rich.console import Console
from rich.table import Table
from rich.panel import Panel
from rich.prompt import Prompt
from rich.text import Text

console = Console()

# Database Simulasi (Data Udinus & Semarang)
kuliner_db = [
    {"id": 1, "nama": "Warteg Mbak Sri", "lokasi": "Jl. Imam Bonjol No. 17 (Depan Udinus)", "lat": -6.9826, "lon": 110.4093, "rating": 4.5, "kat": "Warteg"},
    {"id": 2, "nama": "Kopi Janji Jiwa", "lokasi": "Jl. Imam Bonjol No. 161", "lat": -6.9815, "lon": 110.4091, "rating": 4.3, "kat": "Kafe"},
    {"id": 3, "nama": "Penyetan Mas Jay", "lokasi": "Jl. Nakula (Area Kampus)", "lat": -6.9815, "lon": 110.4090, "rating": 4.5, "kat": "Street Food"},
    {"id": 4, "nama": "Nasi Goreng Pak Karmin", "lokasi": "Jl. Pemuda (Mberok)", "lat": -6.9700, "lon": 110.4200, "rating": 4.9, "kat": "Nasi Goreng"},
    {"id": 5, "nama": "Gudeg Abimanyu", "lokasi": "Jl. Abimanyu No. 7", "lat": -6.9790, "lon": 110.4070, "rating": 4.3, "kat": "Tradisional"},
]

def show_dashboard():
    table = Table(
        title="🚀 DASHBOARD ADMIN - KULINER KAMPUS UDINUS", 
        show_header=True, 
        header_style="bold magenta",
        border_style="blue"
    )
    table.add_column("ID", style="dim", width=4)
    table.add_column("🏪 NAMA TOKO", style="cyan", width=25)
    table.add_column("📍 LOKASI / ALAMAT", style="green", width=40)
    table.add_column("⭐ RATING", style="yellow", justify="center")

    for k in kuliner_db:
        table.add_row(
            str(k['id']), 
            k['nama'], 
            k['lokasi'], 
            f"[bold yellow]{k['rating']}[/bold yellow]"
        )
    
    console.print(table)

def main():
    header = Panel(
        Text("SISTEM INFORMASI KULINER UDINUS\nEngine: CodeIgniter 4 + Leaflet.js", justify="center", style="bold white"),
        subtitle="[italic]Semarang Culinary Mapping[/italic]",
        border_style="bright_blue"
    )
    console.print(header)
    
    while True:
        show_dashboard()
        console.print("\n[bold cyan]Opsi:[/bold cyan] [white]Masukkan ID (Detail) | 'q' (Keluar)[/white]")
        choice = Prompt.ask("[bold]Pilihan Anda[/bold]")

        if choice.lower() == 'q':
            console.print("[bold red]Keluar dari sistem...[/bold red]")
            break

        item = next((x for x in kuliner_db if str(x['id']) == choice), None)

        if item:
            detail_panel = Panel(
                f"[bold cyan]🏪 Nama Toko :[/bold cyan] {item['nama']}\n"
                f"[bold green]📍 Lokasi     :[/bold green] {item['lokasi']}\n"
                f"[bold yellow]🏷️ Kategori   :[/bold yellow] {item['kat']}\n"
                f"[bold magenta]🧭 Koordinat :[/bold magenta] {item['lat']}, {item['lon']}\n"
                f"[bold blue]🌍 Map Link   :[/bold blue] https://www.openstreetmap.org/?mlat={item['lat']}&mlon={item['lon']}\n"
                f"[bold white]⭐ Avg Rating:[/bold white] {item['rating']}/5.0",
                title=f"[bold yellow]DETAIL: {item['nama']}[/bold yellow]",
                border_style="yellow"
            )
            console.print(detail_panel)
            
            rate_input = Prompt.ask("Beri rating baru (1-5) atau tekan Enter untuk kembali", default="")
            if rate_input.isdigit() and 1 <= int(rate_input) <= 5:
                item['rating'] = round((item['rating'] + int(rate_input)) / 2, 1)
                console.print("[bold green]✅ Rating diperbarui secara realtime![/bold green]\n")
        else:
            console.print("[bold red]❌ ID Toko tidak ditemukan![/bold red]")

if __name__ == "__main__":
    main()
