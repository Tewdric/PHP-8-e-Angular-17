import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class Auth {
  private apiURL = 'http://localhost/PHP-8-e-Angular-17/backend/api.php';

  constructor(private http: HttpClient) {}

  register(user: any): Observable<any> {
    return this.http.post(`${this.apiURL}?acao=register`, user);
  }

  login(credentials: any): Observable<any> {
    return this.http.post(`${this.apiURL}?acao=login`, credentials);
  }

  teste(teste: any): Observable<any>  {
    return this.http.get(`${this.apiURL}?acao=teste`, teste); 
  }
}
