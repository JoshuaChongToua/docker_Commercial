import { TestBed } from '@angular/core/testing';

import { ContratUrbanismeService } from './contrat-urbanisme.service';

describe('ContratUrbanismeService', () => {
  let service: ContratUrbanismeService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(ContratUrbanismeService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
