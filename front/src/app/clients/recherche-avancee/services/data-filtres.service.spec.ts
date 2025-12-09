import { TestBed } from '@angular/core/testing';

import { DataFiltresService } from './data-filtres.service';

describe('DataFiltresService', () => {
  let service: DataFiltresService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(DataFiltresService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
