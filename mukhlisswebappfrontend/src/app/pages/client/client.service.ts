import { Injectable } from '@angular/core';
import { environment } from 'src/environments/environment';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { throwError } from 'rxjs/internal/observable/throwError';
import { catchError, Observable } from 'rxjs';
@Injectable({
  providedIn: 'root'
})
export class ClientService {
 private apiUrl = `${environment.apiUrl}`;

  constructor(private http: HttpClient) { }

  getClients():Observable<any>{
      const url = `${this.apiUrl}/allclients`;

    const authToken = localStorage.getItem('authToken');
      console.log('Auth token:', authToken);
      if (!authToken) {
        console.error('No auth token found');
        // Handle missing token (redirect t                                    n token available');
      }

      
      const headers = new HttpHeaders({
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      });
    
      return this.http.get(url, { headers }).pipe(
        catchError(error => {
          if (error.status === 401) {
            // Token might be expired or invalid
            localStorage.removeItem('authToken');
            // Redirect to login or refresh token
          }
          return throwError(error);
        })
      );
  }

 getClientsByMagazinId(magazinId: string): Observable<any> {   // string au lieu de number
  const url = `${this.apiUrl}/clients/${magazinId}`;
  console.log('Fetching clients for magazin ID:', magazinId, 'from:', url);
      const authToken = localStorage.getItem('authToken');
      console.log('Auth token:', authToken);
      if (!authToken) {
        console.error('No auth token found');
        // Handle missing token (redirect t                                    n token available');
      }

      
      const headers = new HttpHeaders({
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      });
  return this.http.get(url, { headers });
}

getHistorique(magazinId: string, clientId: string): Observable<any[]>{
   const authToken = localStorage.getItem('authToken');
      console.log('Auth token:', authToken);
      if (!authToken) {
        console.error('No auth token found');
        // Handle missing token (redirect t                                    n token available');
      }

      
      const headers = new HttpHeaders({
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      });
  return this.http.get<any[]>(`${this.apiUrl}/clients/${magazinId}/${clientId}/historique`, { headers });
}

}
